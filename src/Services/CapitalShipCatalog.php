<?php

namespace Raikia\SeatCapitalTracker\Services;

use Illuminate\Support\Collection;
use Seat\Eveapi\Models\Sde\DgmTypeAttribute;
use Seat\Eveapi\Models\Sde\InvType;

class CapitalShipCatalog
{
    const JUMP_DRIVE_CALIBRATION_TYPE_ID = 21611;

    const REQUIRED_SKILL_ATTRIBUTES = [
        182 => 277,
        183 => 278,
        184 => 279,
        1285 => 1286,
        1289 => 1287,
        1290 => 1288,
    ];

    const SHIP_GROUPS = [
        30 => 'supercapital',
        485 => 'capital',
        4594 => 'capital',
        5120 => 'capital',
        513 => 'capital',
        547 => 'capital',
        659 => 'supercapital',
        883 => 'capital',
        902 => 'capital',
        1538 => 'capital',
    ];

    const GROUP_COLUMNS = [
        547 => 'Carriers',
        5120 => 'Command Carriers',
        1538 => 'FAXes',
        485 => 'Dreads',
        4594 => 'Lancer Dreads',
        659 => 'Supers',
        30 => 'Titans',
        883 => 'Rorquals',
        513 => 'Freighters',
        902 => 'Jump Freighters',
    ];

    const HULL_CATEGORIES = [
        'carrier' => ['label' => 'Carriers', 'default' => true],
        'command_carrier' => ['label' => 'Command Carriers', 'default' => true],
        'fax' => ['label' => 'FAX', 'default' => true],
        'dread_lancer' => ['label' => 'Dreads (Lancer)', 'default' => true],
        'dread_haw' => ['label' => 'Dreads (HAW)', 'default' => true],
        'dread_anticap' => ['label' => 'Dreads (Anti-Cap)', 'default' => true],
        'dread_other' => ['label' => 'Dreads (Other)', 'default' => true],
        'supercarrier' => ['label' => 'Supercarriers', 'default' => false, 'supercapital' => true],
        'titan' => ['label' => 'Titans', 'default' => false, 'supercapital' => true],
        'rorqual' => ['label' => 'Rorquals', 'default' => false],
        'freighter' => ['label' => 'Freighters', 'default' => false],
        'jump_freighter' => ['label' => 'Jump Freighters', 'default' => false],
    ];

    public function groupColumns(bool $includeSupercaps = true): array
    {
        return collect(self::GROUP_COLUMNS)
            ->reject(fn (string $label, int $groupId) => !$includeSupercaps && $this->isSupercapitalGroup($groupId))
            ->all();
    }

    public function shipTypes(bool $includeSupercaps = true): Collection
    {
        return InvType::query()
            ->with('group')
            ->whereIn('groupID', array_keys($this->shipGroups($includeSupercaps)))
            ->where('published', true)
            ->orderBy('typeName')
            ->get(['typeID', 'groupID', 'typeName', 'published']);
    }

    public function shipTypeIds(bool $includeSupercaps = true): array
    {
        return $this->shipTypes($includeSupercaps)->pluck('typeID')->all();
    }

    public function requirementsByShipType(bool $includeSupercaps = true): Collection
    {
        $ships = $this->shipTypes($includeSupercaps)->keyBy('typeID');
        $attributes = DgmTypeAttribute::query()
            ->whereIn('typeID', $ships->keys()->all())
            ->whereIn('attributeID', array_merge(
                array_keys(self::REQUIRED_SKILL_ATTRIBUTES),
                array_values(self::REQUIRED_SKILL_ATTRIBUTES)
            ))
            ->get()
            ->groupBy('typeID');

        $skillTypeIds = $attributes
            ->flatten(1)
            ->whereIn('attributeID', array_keys(self::REQUIRED_SKILL_ATTRIBUTES))
            ->map(function ($attribute) {
                return $this->attributeValue($attribute);
            })
            ->filter()
            ->unique()
            ->values()
            ->all();

        $skillNames = InvType::query()
            ->whereIn('typeID', $skillTypeIds)
            ->pluck('typeName', 'typeID');

        return $ships->mapWithKeys(function ($ship) use ($attributes, $skillNames) {
            $shipAttributes = $attributes->get($ship->typeID, collect())->keyBy('attributeID');
            $requirements = collect(self::REQUIRED_SKILL_ATTRIBUTES)
                ->map(function ($levelAttributeId, $skillAttributeId) use ($shipAttributes, $skillNames) {
                    $skillAttribute = $shipAttributes->get($skillAttributeId);

                    if (!$skillAttribute) {
                        return null;
                    }

                    $skillId = $this->attributeValue($skillAttribute);
                    $level = $this->attributeValue($shipAttributes->get($levelAttributeId)) ?: 1;

                    if (!$skillId) {
                        return null;
                    }

                    return [
                        'skill_id' => $skillId,
                        'skill_name' => $skillNames->get($skillId, 'Skill #' . $skillId),
                        'level' => (int) $level,
                    ];
                })
                ->filter()
                ->values();

            return [
                $ship->typeID => [
                    'type_id' => $ship->typeID,
                    'name' => $ship->typeName,
                    'group_id' => $ship->groupID,
                    'group_name' => optional($ship->group)->groupName,
                    'class' => self::SHIP_GROUPS[$ship->groupID] ?? 'capital',
                    'requirements' => $requirements,
                ],
            ];
        });
    }

    public function isSupercapitalGroup(?int $groupId): bool
    {
        return (self::SHIP_GROUPS[$groupId] ?? null) === 'supercapital';
    }

    public function hullCategories(bool $includeSupercaps = true): array
    {
        return collect(self::HULL_CATEGORIES)
            ->reject(fn (array $category) => !$includeSupercaps && !empty($category['supercapital']))
            ->map(fn (array $category, string $key) => [
                'key' => $key,
                'label' => $category['label'],
                'default' => (bool) ($category['default'] ?? false),
            ])
            ->values()
            ->all();
    }

    public function categoryForHull(array $hull): array
    {
        $categoryKey = match ((int) ($hull['group_id'] ?? 0)) {
            547 => 'carrier',
            5120 => 'command_carrier',
            1538 => 'fax',
            4594 => 'dread_lancer',
            659 => 'supercarrier',
            30 => 'titan',
            883 => 'rorqual',
            513 => 'freighter',
            902 => 'jump_freighter',
            485 => $this->dreadCategory($hull['dread_weapon_profile']['type'] ?? null),
            default => 'other',
        };

        return [
            'key' => $categoryKey,
            'label' => self::HULL_CATEGORIES[$categoryKey]['label'] ?? ($hull['group_name'] ?? 'Other'),
            'default' => (bool) (self::HULL_CATEGORIES[$categoryKey]['default'] ?? false),
        ];
    }

    private function dreadCategory(?string $profileType): string
    {
        return match ($profileType) {
            'haw' => 'dread_haw',
            'anti_cap' => 'dread_anticap',
            'lancer' => 'dread_lancer',
            default => 'dread_other',
        };
    }

    private function shipGroups(bool $includeSupercaps): array
    {
        return collect(self::SHIP_GROUPS)
            ->reject(fn (string $class) => !$includeSupercaps && $class === 'supercapital')
            ->all();
    }

    private function attributeValue($attribute): ?int
    {
        if (!$attribute) {
            return null;
        }

        return $attribute->valueInt !== null
            ? (int) $attribute->valueInt
            : ($attribute->valueFloat !== null ? (int) $attribute->valueFloat : null);
    }
}
