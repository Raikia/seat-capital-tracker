<?php

namespace Raikia\SeatCapitalTracker\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Raikia\SeatCapitalTracker\Models\Integrations\CharacterFitting;
use Seat\Eveapi\Models\Sde\InvType;

class SavedCharacterFittingDoctrineSource
{
    private EveAssetFlagMapper $flagMapper;

    public function __construct(EveAssetFlagMapper $flagMapper)
    {
        $this->flagMapper = $flagMapper;
    }

    public function isAvailable(): bool
    {
        return Schema::hasTable('character_fittings')
            && Schema::hasTable('character_fitting_items');
    }

    public function search(string $query, bool $includeSupercaps = true): array
    {
        $query = trim($query);

        if (strlen($query) < 2 || !$this->isAvailable()) {
            return [];
        }

        $characterIds = $this->currentUserCharacterIds();

        if ($characterIds->isEmpty()) {
            return [];
        }

        return CharacterFitting::query()
            ->with('characterName', 'shipType')
            ->whereIn('character_id', $characterIds)
            ->whereHas('shipType', function ($shipQuery) use ($includeSupercaps) {
                $shipQuery->whereIn('groupID', array_keys(CapitalShipCatalog::SHIP_GROUPS))
                    ->when(!$includeSupercaps, fn ($query) => $query->whereNotIn('groupID', [30, 659]));
            })
            ->where(function ($builder) use ($query) {
                $builder->where('name', 'like', '%' . $this->escapeLike($query) . '%')
                    ->orWhereHas('shipType', fn ($shipQuery) => $shipQuery->where('typeName', 'like', '%' . $this->escapeLike($query) . '%'))
                    ->orWhereHas('characterName', fn ($nameQuery) => $nameQuery->where('name', 'like', '%' . $this->escapeLike($query) . '%'));
            })
            ->orderBy('name')
            ->limit(30)
            ->get()
            ->map(fn (CharacterFitting $fit) => [
                'id' => (int) $fit->id,
                'text' => $this->doctrineName($fit),
            ])
            ->values()
            ->all();
    }

    public function payload(int $id, bool $includeSupercaps = true): ?array
    {
        if (!$this->isAvailable()) {
            return null;
        }

        $characterIds = $this->currentUserCharacterIds();

        if ($characterIds->isEmpty()) {
            return null;
        }

        $fit = CharacterFitting::query()
            ->with('items.type.group', 'shipType', 'characterName')
            ->whereIn('character_id', $characterIds)
            ->find($id);

        if (!$fit || !$this->canViewFit($fit, $includeSupercaps)) {
            return null;
        }

        $payload = $this->fitPayload($fit);

        return [
            'name' => $this->doctrineName($fit),
            'eft_text' => $this->formatEft($payload),
            'fit' => $payload,
        ];
    }

    private function fitPayload(CharacterFitting $fit): array
    {
        return [
            'fitting_id' => (int) $fit->id,
            'esi_fitting_id' => (int) ($fit->fitting_id ?? 0),
            'character_id' => (int) $fit->character_id,
            'character_name' => optional($fit->characterName)->name ?: ('Character #' . $fit->character_id),
            'fitting_name' => $fit->name ?: 'Unnamed Fit',
            'ship_type_id' => (int) $fit->ship_type_id,
            'ship_type_name' => optional($fit->shipType)->typeName ?: 'Unknown Ship',
            'items' => $fit->items
                ->map(function ($item) {
                    $type = $item->type ?: InvType::query()->where('typeID', (int) $item->type_id)->first();

                    if (!$type) {
                        return null;
                    }

                    return [
                        'type_id' => (int) $item->type_id,
                        'type_name' => $type->typeName,
                        'group_name' => optional($type->group)->groupName,
                        'quantity' => max(1, (int) $item->quantity),
                        'flag' => $item->flag ?? 0,
                        'slot_group' => $this->flagMapper->slotGroup($item->flag ?? 0),
                    ];
                })
                ->filter()
                ->values()
                ->all(),
        ];
    }

    private function canViewFit(CharacterFitting $fit, bool $includeSupercaps): bool
    {
        $groupId = (int) optional($fit->shipType)->groupID;

        if (!array_key_exists($groupId, CapitalShipCatalog::SHIP_GROUPS)) {
            return false;
        }

        return $includeSupercaps || CapitalShipCatalog::SHIP_GROUPS[$groupId] !== 'supercapital';
    }

    private function doctrineName(CharacterFitting $fit): string
    {
        $shipName = optional($fit->shipType)->typeName ?: 'Unknown Ship';
        $fitName = $fit->name ?: 'Unnamed Fit';
        $characterName = optional($fit->characterName)->name ?: ('Character #' . $fit->character_id);

        return $shipName . ': ' . $fitName . ' (' . $characterName . ')';
    }

    private function formatEft(array $fit): string
    {
        $lines = [
            '[' . ($fit['ship_type_name'] ?: 'Unknown Ship') . ', ' . ($fit['fitting_name'] ?: 'Unnamed Fit') . ']',
        ];
        $groups = collect($fit['items'] ?? [])->groupBy(fn ($item) => $item['slot_group'] ?? 'Other');

        foreach (['Low Slots', 'Medium Slots', 'High Slots', 'Rigs', 'Subsystem Slots'] as $section) {
            $this->appendEftSection($lines, $groups->get($section, collect()), true);
        }

        $bottomItems = collect([
            'Cargo',
            'Fleet Hangar',
            'Ammo Hold',
            'Fuel Bay',
            'Drone Bay',
            'Fighter Bay',
            'Fighter Tubes',
            'Other',
        ])
            ->flatMap(fn ($section) => $groups->get($section, collect()))
            ->values();

        $this->appendEftSection($lines, $bottomItems, false);

        return trim(implode("\n", $lines));
    }

    private function appendEftSection(array &$lines, Collection $items, bool $repeatQuantities): void
    {
        if ($items->isEmpty()) {
            return;
        }

        $sectionLines = [];

        foreach ($items as $item) {
            $quantity = max(1, (int) ($item['quantity'] ?? 1));
            $name = (string) ($item['type_name'] ?? '');

            if ($name === '') {
                continue;
            }

            if ($repeatQuantities) {
                for ($i = 0; $i < $quantity; $i++) {
                    $sectionLines[] = $name;
                }

                continue;
            }

            $sectionLines[] = $quantity > 1 ? $name . ' x' . $quantity : $name;
        }

        if (empty($sectionLines)) {
            return;
        }

        if (count($lines) > 1) {
            $lines[] = '';
        }

        array_push($lines, ...$sectionLines);
    }

    private function currentUserCharacterIds(): Collection
    {
        $user = auth()->user();

        if (!$user) {
            return collect();
        }

        $characterIds = method_exists($user, 'associatedCharacterIds')
            ? collect($user->associatedCharacterIds())
            : collect();

        if ($characterIds->isEmpty() && $user->main_character_id) {
            $characterIds->push($user->main_character_id);
        }

        if ($characterIds->isEmpty() && method_exists($user, 'refresh_tokens')) {
            $characterIds = $user->refresh_tokens()->pluck('character_id');
        }

        return $characterIds
            ->map(fn ($characterId) => (int) $characterId)
            ->filter()
            ->unique()
            ->values();
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}
