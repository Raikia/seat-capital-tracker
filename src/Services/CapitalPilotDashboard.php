<?php

namespace Raikia\SeatCapitalTracker\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Raikia\SeatCapitalTracker\Models\CapitalTrackerSetting;
use Raikia\SeatCapitalTracker\Models\TrackedEntity;
use Seat\Eveapi\Models\Assets\CharacterAsset;
use Seat\Eveapi\Models\Character\CharacterInfo;
use Seat\Eveapi\Models\Character\CharacterSkill;
use Seat\Eveapi\Models\Location\CharacterLocation;
use Seat\Eveapi\Models\Location\CharacterShip;
use Seat\Eveapi\Models\Sde\SolarSystem;
use Seat\Eveapi\Models\Sde\StaStation;

class CapitalPilotDashboard
{
    private CapitalShipCatalog $catalog;
    private DoctrineFitMatcher $doctrineMatcher;
    private EveAssetFlagMapper $flagMapper;
    private array $rowsCache = [];
    private array $solarSystemNameCache = [];
    private array $solarSystemRegionNameCache = [];
    private array $stationSystemIdCache = [];

    public function __construct(CapitalShipCatalog $catalog, DoctrineFitMatcher $doctrineMatcher, EveAssetFlagMapper $flagMapper)
    {
        $this->catalog = $catalog;
        $this->doctrineMatcher = $doctrineMatcher;
        $this->flagMapper = $flagMapper;
    }

    public function pilots(Request $request, bool $includeSupercaps = true): Collection
    {
        return $this->buildRows($includeSupercaps)
            ->filter(fn (array $row) => count($row['eligible_group_names']) > 0)
            ->sortBy([
                ['supercapital_ready', 'desc'],
                ['capital_ready', 'desc'],
                ['main_character_name', 'asc'],
                ['character_name', 'asc'],
            ])
            ->values();
    }

    public function hulls(Request $request, bool $includeSupercaps = true): Collection
    {
        return $this->hullsFromRows($this->buildRows($includeSupercaps), $includeSupercaps);
    }

    public function fleetHelper(array $names, bool $includeSupercaps = true, array $composition = []): array
    {
        return $this->fleetHelperFromHulls($names, $this->accountHulls($includeSupercaps), $composition);
    }

    public function fleetHelperFromHulls(array $names, Collection|array $hulls, array $composition = []): array
    {
        $requestedNames = collect($names)
            ->map(fn ($name) => trim((string) $name))
            ->filter()
            ->unique(fn ($name) => mb_strtolower($name))
            ->values();
        $compositionByName = collect($composition)
            ->mapWithKeys(function (array $row) {
                $name = trim((string) ($row['name'] ?? ''));

                if ($name === '') {
                    return [];
                }

                return [
                    mb_strtolower($name) => [
                        'name' => $name,
                        'location' => trim((string) ($row['location'] ?? '')),
                        'ship_type' => trim((string) ($row['ship_type'] ?? '')),
                        'ship_class' => trim((string) ($row['ship_class'] ?? '')),
                    ],
                ];
            });

        if ($requestedNames->isEmpty()) {
            return [
                'requested' => 0,
                'matched' => 0,
                'accounts' => 0,
                'unmatched' => [],
                'hulls' => [],
            ];
        }

        $matchedCharacters = CharacterInfo::query()
            ->with('user.main_character')
            ->whereIn('name', $requestedNames->all())
            ->get(['character_id', 'name']);
        $matchedNames = $matchedCharacters
            ->mapWithKeys(fn (CharacterInfo $character) => [mb_strtolower($character->name) => true]);
        $sacrificesByCharacterId = $matchedCharacters
            ->mapWithKeys(function (CharacterInfo $character) use ($compositionByName) {
                $composition = $compositionByName->get(mb_strtolower($character->name));

                if (!$composition || ($composition['ship_type'] ?? '') === '') {
                    return [];
                }

                return [$character->character_id => $composition];
            });
        $accountKeys = $matchedCharacters
            ->map(fn (CharacterInfo $character) => $this->mainCharacterKey($character))
            ->filter()
            ->unique()
            ->values();
        $matchedHulls = collect($hulls)
            ->filter(fn (array $hull) => $accountKeys->contains((string) ($hull['main_character_key'] ?? '')))
            ->map(function (array $hull) use ($sacrificesByCharacterId) {
                $sacrifice = $sacrificesByCharacterId->get((int) ($hull['character_id'] ?? 0));

                if (!$sacrifice) {
                    unset($hull['fleet_sacrifice']);

                    return $hull;
                }

                $hull['fleet_sacrifice'] = [
                    'ship_type' => $sacrifice['ship_type'],
                    'ship_class' => $sacrifice['ship_class'],
                    'location' => $sacrifice['location'],
                ];

                return $hull;
            })
            ->sortBy([
                ['main_character_name', 'asc'],
                ['character_name', 'asc'],
                ['group_name', 'asc'],
                ['type_name', 'asc'],
            ])
            ->values();

        return [
            'requested' => $requestedNames->count(),
            'matched' => $matchedCharacters->count(),
            'accounts' => $accountKeys->count(),
            'unmatched' => $requestedNames
                ->reject(fn ($name) => $matchedNames->has(mb_strtolower($name)))
                ->values()
                ->all(),
            'hulls' => $matchedHulls->all(),
        ];
    }

    public function accountHulls(bool $includeSupercaps = true): Collection
    {
        $requirements = $this->catalog->requirementsByShipType($includeSupercaps);
        $shipTypeIds = $requirements->keys()->all();

        if ($requirements->isEmpty()) {
            return collect();
        }

        $characterIds = CharacterAsset::query()
            ->whereIn('type_id', $shipTypeIds)
            ->pluck('character_id')
            ->merge(CharacterShip::query()
                ->whereIn('ship_type_id', $shipTypeIds)
                ->pluck('character_id'))
            ->filter()
            ->unique()
            ->values();

        if ($characterIds->isEmpty()) {
            return collect();
        }

        $characters = CharacterInfo::query()
            ->with('affiliation.corporation', 'affiliation.alliance', 'user.main_character')
            ->whereIn('character_id', $characterIds->all())
            ->orderBy('name')
            ->get(['character_id', 'name']);

        return $this->hullsFromRows($this->rowsForCharacters($characters, $includeSupercaps), $includeSupercaps);
    }

    public function hullByIdentity(array $identity, bool $includeSupercaps = true): ?array
    {
        $characterId = (int) ($identity['character_id'] ?? 0);
        $itemId = filled($identity['item_id'] ?? null) ? (int) $identity['item_id'] : null;
        $source = (string) ($identity['source'] ?? '');
        $typeId = filled($identity['type_id'] ?? null) ? (int) $identity['type_id'] : null;

        if ($characterId <= 0) {
            return null;
        }

        return $this->accountHulls($includeSupercaps)
            ->first(function (array $hull) use ($characterId, $itemId, $source, $typeId) {
                if ((int) ($hull['character_id'] ?? 0) !== $characterId) {
                    return false;
                }

                if ($itemId !== null && (int) ($hull['item_id'] ?? 0) !== $itemId) {
                    return false;
                }

                if ($source !== '' && (string) ($hull['source'] ?? '') !== $source) {
                    return false;
                }

                if ($typeId !== null && (int) ($hull['type_id'] ?? 0) !== $typeId) {
                    return false;
                }

                return true;
            });
    }

    public function summary(bool $includeSupercaps = true): array
    {
        $rows = $this->buildRows($includeSupercaps);

        $summary = [
            'tracked_entities' => TrackedEntity::query()->count(),
            'pilots' => $rows->count(),
            'capital_assets' => $this->countAssetsByClass($rows, 'capital'),
            'with_assets' => $rows->filter(fn (array $row) => count($row['assets']) > 0)->count(),
            'total_hulls' => $rows->sum(fn (array $row) => count($row['assets'])),
        ];

        if ($includeSupercaps) {
            $summary['supercapital_assets'] = $this->countAssetsByClass($rows, 'supercapital');
            $summary['supercarrier_assets'] = $this->countAssetsByGroup($rows, 659);
            $summary['titan_assets'] = $this->countAssetsByGroup($rows, 30);
        }

        return $summary;
    }

    public function freshness(): array
    {
        $trackedEntities = TrackedEntity::query()->get();

        if ($trackedEntities->isEmpty()) {
            return $this->emptyFreshness();
        }

        $characterIds = $this->trackedCharacters($trackedEntities)->pluck('character_id')->all();

        if (count($characterIds) === 0) {
            return $this->emptyFreshness();
        }

        return [
            'skills' => $this->freshnessRow('Skills', CharacterSkill::query()->whereIn('character_id', $characterIds)->max('updated_at')),
            'assets' => $this->freshnessRow('Assets', CharacterAsset::query()->whereIn('character_id', $characterIds)->max('updated_at')),
            'locations' => $this->freshnessRow('Locations', CharacterLocation::query()->whereIn('character_id', $characterIds)->max('updated_at')),
            'current_ship' => $this->freshnessRow('Current Ship', CharacterShip::query()->whereIn('character_id', $characterIds)->max('updated_at')),
        ];
    }

    private function emptyFreshness(): array
    {
        return [
            'skills' => $this->freshnessRow('Skills', null),
            'assets' => $this->freshnessRow('Assets', null),
            'locations' => $this->freshnessRow('Locations', null),
            'current_ship' => $this->freshnessRow('Current Ship', null),
        ];
    }

    private function freshnessRow(string $label, mixed $updatedAt): array
    {
        $timestamp = filled($updatedAt) ? Carbon::parse($updatedAt) : null;

        return [
            'label' => $label,
            'updated_at' => $timestamp,
            'display' => $timestamp ? $timestamp->diffForHumans() : 'No data',
            'title' => $timestamp ? $timestamp->toDayDateTimeString() : 'No refresh data found for tracked characters.',
            'stale' => !$timestamp || $timestamp->lt(now()->subHours(24)),
        ];
    }

    private function buildRows(bool $includeSupercaps): Collection
    {
        $cacheKey = $includeSupercaps ? 'with-supercaps' : 'without-supercaps';

        if (array_key_exists($cacheKey, $this->rowsCache)) {
            return $this->rowsCache[$cacheKey];
        }

        $trackedEntities = TrackedEntity::query()->get();

        if ($trackedEntities->isEmpty()) {
            return $this->rowsCache[$cacheKey] = collect();
        }

        return $this->rowsCache[$cacheKey] = $this->rowsForCharacters($this->trackedCharacters($trackedEntities), $includeSupercaps);
    }

    private function rowsForCharacters(Collection $characters, bool $includeSupercaps): Collection
    {
        $requirements = $this->catalog->requirementsByShipType($includeSupercaps);
        $shipTypeIds = $requirements->keys()->all();
        $characterIds = $characters->pluck('character_id')->all();

        if ($characters->isEmpty() || $requirements->isEmpty()) {
            return collect();
        }

        $skillsByCharacter = CharacterSkill::query()
            ->whereIn('character_id', $characterIds)
            ->whereIn('skill_id', $requirements->pluck('requirements')->flatten(1)->pluck('skill_id')->push(CapitalShipCatalog::JUMP_DRIVE_CALIBRATION_TYPE_ID)->unique()->all())
            ->get(['character_id', 'skill_id', 'trained_skill_level'])
            ->groupBy('character_id')
            ->map(fn (Collection $skills) => $skills->pluck('trained_skill_level', 'skill_id'));

        $assetsByCharacter = CharacterAsset::query()
            ->with('type.group', 'station', 'structure', 'solar_system')
            ->whereIn('character_id', $characterIds)
            ->whereIn('type_id', $shipTypeIds)
            ->get()
            ->groupBy('character_id');

        $shipsByCharacter = CharacterShip::query()
            ->with('type.group')
            ->whereIn('character_id', $characterIds)
            ->whereIn('ship_type_id', $shipTypeIds)
            ->get()
            ->keyBy('character_id');

        $shipItemIds = $assetsByCharacter
            ->flatten(1)
            ->pluck('item_id')
            ->merge($shipsByCharacter->pluck('ship_item_id'))
            ->filter()
            ->unique()
            ->values();

        $contentsByCharacterAndShip = CharacterAsset::query()
            ->with('type.group')
            ->whereIn('character_id', $characterIds)
            ->whereIn('location_id', $shipItemIds->all() ?: [0])
            ->get()
            ->groupBy(fn (CharacterAsset $asset) => $asset->character_id . ':' . $asset->location_id);

        $locations = CharacterLocation::query()
            ->with('solar_system', 'station', 'structure')
            ->whereIn('character_id', $characterIds)
            ->get()
            ->keyBy('character_id');

        return $characters->map(function (CharacterInfo $character) use ($requirements, $skillsByCharacter, $assetsByCharacter, $shipsByCharacter, $contentsByCharacterAndShip, $locations, $includeSupercaps) {
            $skills = $skillsByCharacter->get($character->character_id, collect());
            $eligibleShips = $requirements->filter(function (array $ship) use ($skills) {
                return $ship['requirements']->every(function (array $requirement) use ($skills) {
                    return (int) $skills->get($requirement['skill_id'], 0) >= $requirement['level'];
                });
            });

            $assets = $assetsByCharacter->get($character->character_id, collect())
                ->map(function (CharacterAsset $asset) use ($contentsByCharacterAndShip) {
                    return $this->formatAsset($asset, $contentsByCharacterAndShip->get($asset->character_id . ':' . $asset->item_id, collect()));
                })
                ->values();
            $location = $locations->get($character->character_id);
            $currentLocation = $this->formatCharacterLocation($location);
            $currentLocationSystem = $this->formatCharacterLocationSystem($location);
            $currentLocationRegion = $this->formatCharacterLocationRegion($location);
            $currentShip = $shipsByCharacter->get($character->character_id);

            if ($currentShip) {
                $currentShipAsset = $this->formatCurrentShip($currentShip, $currentLocation, $currentLocationSystem, $currentLocationRegion, $contentsByCharacterAndShip->get($currentShip->character_id . ':' . $currentShip->ship_item_id, collect()));
                $assets = $assets
                    ->reject(fn (array $asset) => $asset['item_id'] !== null && $asset['item_id'] === $currentShipAsset['item_id'])
                    ->prepend($currentShipAsset)
                    ->values();
            }

            $assetsByGroup = $assets->groupBy('group_id');
            $eligibleGroups = $eligibleShips
                ->groupBy('group_id')
                ->map(fn (Collection $ships) => [
                    'group_name' => $ships->first()['group_name'],
                    'class' => $ships->first()['class'],
                    'ships' => $ships->pluck('name')->values()->all(),
                ]);
            $readinessByGroup = collect($this->catalog->groupColumns($includeSupercaps))
                ->mapWithKeys(function (string $label, int $groupId) use ($eligibleGroups, $assetsByGroup) {
                    return [
                        $groupId => [
                            'label' => $label,
                            'eligible' => $eligibleGroups->has($groupId),
                            'ships' => $eligibleGroups->get($groupId)['ships'] ?? [],
                            'assets' => $assetsByGroup->get($groupId, collect())->values()->all(),
                        ],
                    ];
                })
                ->all();

            return [
                'character_id' => $character->character_id,
                'character_name' => $character->name,
                'main_character_id' => optional(optional($character->user)->main_character)->character_id,
                'main_character_name' => optional(optional($character->user)->main_character)->name ?: optional($character->user)->name,
                'corporation_id' => optional($character->affiliation)->corporation_id,
                'corporation_name' => optional(optional($character->affiliation)->corporation)->name,
                'alliance_id' => optional($character->affiliation)->alliance_id,
                'alliance_name' => optional(optional($character->affiliation)->alliance)->name,
                'eligible_group_names' => $eligibleShips->pluck('group_name')->unique()->sort()->values()->all(),
                'readiness_by_group' => $readinessByGroup,
                'capital_ready' => $eligibleShips->contains(fn (array $ship) => $ship['class'] === 'capital'),
                'supercapital_ready' => $eligibleShips->contains(fn (array $ship) => $ship['class'] === 'supercapital'),
                'jump_calibration_v' => (int) $skills->get(CapitalShipCatalog::JUMP_DRIVE_CALIBRATION_TYPE_ID, 0) >= 5,
                'assets' => $assets->all(),
                'assets_by_group' => $assetsByGroup
                    ->map(fn (Collection $groupAssets) => $groupAssets->values()->all())
                    ->all(),
                'current_location' => $currentLocation,
            ];
        })
            ->filter()
            ->values();
    }

    private function trackedCharacters(Collection $trackedEntities): Collection
    {
        $characters = $this->monitoredCharacters($trackedEntities);

        if (!CapitalTrackerSetting::bool(CapitalTrackerSetting::INCLUDE_ASSOCIATED_ALTS)) {
            return $characters;
        }

        return $this->associatedCharactersFor($characters);
    }

    private function monitoredCharacters(Collection $trackedEntities): Collection
    {
        $corporationIds = $trackedEntities
            ->where('entity_type', TrackedEntity::TYPE_CORPORATION)
            ->pluck('entity_id')
            ->all();
        $allianceIds = $trackedEntities
            ->where('entity_type', TrackedEntity::TYPE_ALLIANCE)
            ->pluck('entity_id')
            ->all();

        return CharacterInfo::query()
            ->with('affiliation.corporation', 'affiliation.alliance', 'user.main_character')
            ->whereHas('affiliation', function ($query) use ($corporationIds, $allianceIds) {
                $query->when(count($corporationIds) > 0 || count($allianceIds) > 0, function ($query) use ($corporationIds, $allianceIds) {
                    $query->where(function ($inner) use ($corporationIds, $allianceIds) {
                        if (count($corporationIds) > 0) {
                            $inner->orWhereIn('corporation_id', $corporationIds);
                        }

                        if (count($allianceIds) > 0) {
                            $inner->orWhereIn('alliance_id', $allianceIds);
                        }
                    });
                });
            })
            ->orderBy('name')
            ->get(['character_id', 'name']);
    }

    private function associatedCharactersFor(Collection $characters): Collection
    {
        if ($characters->isEmpty()) {
            return collect();
        }

        $userIds = $characters
            ->map(fn (CharacterInfo $character) => optional($character->user)->id)
            ->filter()
            ->unique()
            ->values()
            ->all();
        $unassociatedCharacterIds = $characters
            ->filter(fn (CharacterInfo $character) => !optional($character->user)->id)
            ->pluck('character_id')
            ->all();

        return CharacterInfo::query()
            ->with('affiliation.corporation', 'affiliation.alliance', 'user.main_character')
            ->where(function ($query) use ($userIds, $unassociatedCharacterIds) {
                if (count($userIds) > 0) {
                    $query->whereHas('user', fn ($userQuery) => $userQuery->whereIn('id', $userIds));
                }

                if (count($unassociatedCharacterIds) > 0) {
                    $method = count($userIds) > 0 ? 'orWhereIn' : 'whereIn';
                    $query->{$method}('character_id', $unassociatedCharacterIds);
                }
            })
            ->orderBy('name')
            ->get(['character_id', 'name']);
    }

    private function hullsFromRows(Collection $rows, bool $includeSupercaps): Collection
    {
        return $rows
            ->flatMap(function (array $row) use ($includeSupercaps) {
                return collect($row['assets'])->map(function (array $asset) use ($row, $includeSupercaps) {
                    $hull = array_merge($asset, [
                        'character_id' => $row['character_id'],
                        'character_name' => $row['character_name'],
                        'main_character_id' => $row['main_character_id'],
                        'main_character_name' => $row['main_character_name'],
                        'main_character_key' => $row['main_character_id'] ?: $row['main_character_name'] ?: $row['character_id'],
                        'corporation_id' => $row['corporation_id'],
                        'corporation_name' => $row['corporation_name'],
                        'alliance_id' => $row['alliance_id'],
                        'alliance_name' => $row['alliance_name'],
                        'ship_class' => CapitalShipCatalog::SHIP_GROUPS[$asset['group_id'] ?? null] ?? null,
                    ]);

                    $hull['dread_weapon_profile'] = $this->dreadWeaponProfile($hull);
                    $category = $this->catalog->categoryForHull($hull);
                    $hull['category_key'] = $category['key'];
                    $hull['category_label'] = $category['label'];
                    $hull['doctrine_match'] = $this->doctrineMatcher->bestMatch($hull, $includeSupercaps);

                    return $hull;
                });
            })
            ->sortBy([
                ['main_character_name', 'asc'],
                ['character_name', 'asc'],
                ['group_name', 'asc'],
                ['type_name', 'asc'],
            ])
            ->values();
    }

    private function mainCharacterKey(CharacterInfo $character): string
    {
        return (string) (optional(optional($character->user)->main_character)->character_id
            ?: optional(optional($character->user)->main_character)->name
            ?: $character->character_id);
    }

    private function hasAssetClass(array $row, string $class): bool
    {
        return collect($row['assets'])->contains(function (array $asset) use ($class) {
            return (CapitalShipCatalog::SHIP_GROUPS[$asset['group_id'] ?? null] ?? null) === $class;
        });
    }

    private function countAssetsByClass(Collection $rows, string $class): int
    {
        return $rows->sum(function (array $row) use ($class) {
            return collect($row['assets'])->filter(function (array $asset) use ($class) {
                return (CapitalShipCatalog::SHIP_GROUPS[$asset['group_id'] ?? null] ?? null) === $class;
            })->count();
        });
    }

    private function countAssetsByGroup(Collection $rows, int $groupId): int
    {
        return $rows->sum(function (array $row) use ($groupId) {
            return collect($row['assets'])->where('group_id', $groupId)->count();
        });
    }

    private function formatAsset(CharacterAsset $asset, Collection $contents): array
    {
        return [
            'item_id' => $asset->item_id,
            'type_id' => $asset->type_id,
            'type_name' => optional($asset->type)->typeName ?: ('Type #' . $asset->type_id),
            'group_id' => optional(optional($asset->type)->group)->groupID,
            'group_name' => optional(optional($asset->type)->group)->groupName,
            'location' => $this->formatAssetLocation($asset),
            'location_system' => $this->formatAssetLocationSystem($asset),
            'location_region' => $this->formatAssetLocationRegion($asset),
            'location_flag' => $asset->location_flag,
            'name' => $asset->name,
            'source' => 'asset',
            'fit_items' => $this->formatFitItems($contents),
        ];
    }

    private function formatCurrentShip(CharacterShip $ship, ?string $currentLocation, ?string $currentLocationSystem, ?string $currentLocationRegion, Collection $contents): array
    {
        return [
            'item_id' => $ship->ship_item_id,
            'type_id' => $ship->ship_type_id,
            'type_name' => optional($ship->type)->typeName ?: ('Type #' . $ship->ship_type_id),
            'group_id' => optional(optional($ship->type)->group)->groupID,
            'group_name' => optional(optional($ship->type)->group)->groupName,
            'location' => $currentLocation ?: 'Current location unknown',
            'location_system' => $currentLocationSystem,
            'location_region' => $currentLocationRegion,
            'location_flag' => 'Current Ship',
            'name' => $ship->ship_name,
            'source' => 'current_ship',
            'fit_items' => $this->formatFitItems($contents),
        ];
    }

    private function formatFitItems(Collection $contents): array
    {
        return $contents
            ->map(fn (CharacterAsset $asset) => [
                'type_id' => $asset->type_id,
                'type_name' => optional($asset->type)->typeName ?: ('Type #' . $asset->type_id),
                'group_id' => optional(optional($asset->type)->group)->groupID,
                'group_name' => optional(optional($asset->type)->group)->groupName,
                'quantity' => max(1, (int) $asset->quantity),
                'flag' => $asset->location_flag,
                'slot_group' => $this->flagMapper->slotGroup($asset->location_flag),
            ])
            ->sortBy([
                ['slot_group', 'asc'],
                ['type_name', 'asc'],
            ])
            ->values()
            ->all();
    }

    private function dreadWeaponProfile(array $hull): ?array
    {
        if ((int) ($hull['group_id'] ?? 0) === 4594) {
            return [
                'type' => 'lancer',
                'label' => 'Lancer',
                'badge' => 'badge-purple',
                'weapons' => collect($hull['fit_items'] ?? [])
                    ->where('slot_group', 'High Slots')
                    ->pluck('type_name')
                    ->unique()
                    ->values()
                    ->all(),
            ];
        }

        if ((int) ($hull['group_id'] ?? 0) !== 485) {
            return null;
        }

        $highSlotWeapons = collect($hull['fit_items'] ?? [])
            ->where('slot_group', 'High Slots')
            ->filter(function (array $item) {
                $groupName = (string) ($item['group_name'] ?? '');

                return str_contains($groupName, 'Weapon')
                    || str_contains($groupName, 'Missile Launcher');
            });

        $hawWeapons = $highSlotWeapons->filter(fn (array $item) => $this->isHawDreadWeapon($item))->values();
        $antiCapWeapons = $highSlotWeapons->filter(fn (array $item) => $this->isAntiCapDreadWeapon($item))->values();

        if ($hawWeapons->isNotEmpty() && $antiCapWeapons->isNotEmpty()) {
            return [
                'type' => 'mixed',
                'label' => 'Mixed',
                'badge' => 'badge-warning',
                'weapons' => $highSlotWeapons->pluck('type_name')->unique()->values()->all(),
            ];
        }

        if ($hawWeapons->isNotEmpty()) {
            return [
                'type' => 'haw',
                'label' => 'HAW',
                'badge' => 'badge-info',
                'weapons' => $hawWeapons->pluck('type_name')->unique()->values()->all(),
            ];
        }

        if ($antiCapWeapons->isNotEmpty()) {
            return [
                'type' => 'anti_cap',
                'label' => 'Anti-Cap',
                'badge' => 'badge-danger',
                'weapons' => $antiCapWeapons->pluck('type_name')->unique()->values()->all(),
            ];
        }

        return [
            'type' => 'unknown',
            'label' => 'Unknown',
            'badge' => 'badge-secondary',
            'weapons' => $highSlotWeapons->pluck('type_name')->unique()->values()->all(),
        ];
    }

    private function isHawDreadWeapon(array $item): bool
    {
        $typeName = mb_strtolower((string) ($item['type_name'] ?? ''));
        $groupName = mb_strtolower((string) ($item['group_name'] ?? ''));

        return str_contains($groupName, 'rapid torpedo')
            || str_contains($typeName, 'rapid torpedo')
            || str_contains($typeName, 'quad mega pulse')
            || str_contains($typeName, 'quad 800mm')
            || str_contains($typeName, 'dual 1000mm')
            || str_contains($typeName, 'high angle');
    }

    private function isAntiCapDreadWeapon(array $item): bool
    {
        $typeName = mb_strtolower((string) ($item['type_name'] ?? ''));

        return str_contains($typeName, 'capital torpedo')
            || str_contains($typeName, 'xl torpedo')
            || str_contains($typeName, 'ion siege')
            || str_contains($typeName, 'dual giga')
            || str_contains($typeName, 'quad 3500mm')
            || str_contains($typeName, 'hexa 2500mm')
            || str_contains($typeName, 'supratidal')
            || str_contains($typeName, 'ultratidal');
    }

    private function formatAssetLocation(CharacterAsset $asset): string
    {
        if ($asset->location_flag === 'AssetSafety') {
            return 'Asset Safety';
        }

        if ($asset->location_type === 'station' && filled(optional($asset->station)->name)) {
            return $asset->station->name;
        }

        if ($asset->location_type === 'solar_system' && filled(optional($asset->solar_system)->name)) {
            return $asset->solar_system->name;
        }

        if (filled(optional($asset->structure)->name)) {
            return $asset->structure->name;
        }

        if (filled($asset->map_name)) {
            return $asset->map_name;
        }

        return 'Location #' . $asset->location_id;
    }

    private function formatAssetLocationSystem(CharacterAsset $asset): ?string
    {
        if (filled(optional($asset->structure)->solar_system_id)) {
            return $this->solarSystemName((int) $asset->structure->solar_system_id);
        }

        $stationSystemId = $this->stationSystemId((int) $asset->location_id);

        if (filled($stationSystemId)) {
            return $this->solarSystemName((int) $stationSystemId);
        }

        if ($asset->location_type === 'solar_system') {
            return $this->solarSystemName((int) $asset->location_id) ?: optional($asset->solar_system)->name;
        }

        return filled($asset->map_name) && $asset->map_name !== 'Unknown' ? $asset->map_name : null;
    }

    private function formatAssetLocationRegion(CharacterAsset $asset): ?string
    {
        if (filled(optional($asset->structure)->solar_system_id)) {
            return $this->solarSystemRegionName((int) $asset->structure->solar_system_id);
        }

        $stationSystemId = $this->stationSystemId((int) $asset->location_id);

        if (filled($stationSystemId)) {
            return $this->solarSystemRegionName((int) $stationSystemId);
        }

        if ($asset->location_type === 'solar_system') {
            return $this->solarSystemRegionName((int) $asset->location_id);
        }

        return null;
    }

    private function formatCharacterLocation(?CharacterLocation $location): ?string
    {
        if (!$location) {
            return null;
        }

        if (filled(optional($location->structure)->name)) {
            return $location->structure->name;
        }

        if (filled(optional($location->station)->stationName)) {
            return $location->station->stationName;
        }

        if (filled(optional($location->solar_system)->name)) {
            return $location->solar_system->name;
        }

        return null;
    }

    private function formatCharacterLocationSystem(?CharacterLocation $location): ?string
    {
        if (!$location || !$location->solar_system_id) {
            return null;
        }

        return $this->solarSystemName((int) $location->solar_system_id);
    }

    private function formatCharacterLocationRegion(?CharacterLocation $location): ?string
    {
        if (!$location || !$location->solar_system_id) {
            return null;
        }

        return $this->solarSystemRegionName((int) $location->solar_system_id);
    }

    private function solarSystemName(int $systemId): ?string
    {
        if ($systemId <= 0) {
            return null;
        }

        if (!array_key_exists($systemId, $this->solarSystemNameCache)) {
            $this->solarSystemNameCache[$systemId] = optional(SolarSystem::query()->find($systemId))->name;
        }

        return $this->solarSystemNameCache[$systemId];
    }

    private function solarSystemRegionName(int $systemId): ?string
    {
        if ($systemId <= 0) {
            return null;
        }

        if (!array_key_exists($systemId, $this->solarSystemRegionNameCache)) {
            $system = SolarSystem::query()->find($systemId);

            $this->solarSystemRegionNameCache[$systemId] = $system
                ? DB::table('regions')->where('region_id', $system->region_id)->value('name')
                : null;
        }

        return $this->solarSystemRegionNameCache[$systemId];
    }

    private function stationSystemId(int $stationId): ?int
    {
        if ($stationId <= 0) {
            return null;
        }

        if (!array_key_exists($stationId, $this->stationSystemIdCache)) {
            $station = StaStation::query()->find($stationId);
            $systemId = $station ? (int) $station->getRawOriginal('solarSystemID') : 0;

            $this->stationSystemIdCache[$stationId] = $systemId > 0 ? $systemId : null;
        }

        return $this->stationSystemIdCache[$stationId];
    }
}
