<?php

namespace Raikia\SeatCapitalTracker\Services;

use Illuminate\Support\Collection;
use Raikia\SeatCapitalTracker\Models\DoctrineFit;

class DoctrineFitMatcher
{
    private array $doctrinesCache = [];

    private const MATCH_SLOT_GROUPS = [
        'High Slots',
        'Medium Slots',
        'Low Slots',
        'Rigs',
        'Drone Bay',
        'Fighter Bay',
        'Fighter Tubes',
    ];

    public function bestMatch(array $hull, bool $includeSupercaps): array
    {
        $doctrines = $this->doctrines($includeSupercaps)
            ->where('ship_type_id', (int) ($hull['type_id'] ?? 0));

        if ($doctrines->isEmpty()) {
            return [
                'has_doctrine' => false,
                'matched' => false,
                'name' => 'Not Doctrine',
                'percent' => 0,
                'doctrine_options' => [],
                'diff' => $this->emptyDiff(),
            ];
        }

        $actual = $this->normalizeItems($hull['fit_items'] ?? [], true);

        $matches = $doctrines
            ->map(function (DoctrineFit $doctrine) use ($actual) {
                $expected = $this->normalizeItems($doctrine->parsed_fit['items'] ?? [], true);
                $expectedTotal = $this->totalQuantity($expected);
                $matched = 0;

                foreach ($expected as $typeId => $item) {
                    $matched += $this->matchingSlotQuantity($item, $actual[$typeId] ?? []);
                }

                $percent = $expectedTotal > 0 ? (int) round(($matched / $expectedTotal) * 100) : 0;

                return [
                    'has_doctrine' => true,
                    'matched' => $percent >= 70,
                    'name' => $doctrine->name,
                    'percent' => $percent,
                    'doctrine_id' => $doctrine->id,
                    'doctrine_name' => $doctrine->name,
                    'ship_type_name' => $doctrine->ship_type_name,
                    'doctrine_fit' => [
                        'ship_type_id' => $doctrine->ship_type_id,
                        'ship_type_name' => $doctrine->ship_type_name,
                        'fitting_name' => $doctrine->name,
                        'items' => $doctrine->parsed_fit['items'] ?? [],
                    ],
                    'diff' => $this->diff($expected, $actual),
                ];
            })
            ->sortByDesc('percent')
            ->values();

        $best = $matches->first();

        if (!$best) {
            return [
                'has_doctrine' => false,
                'matched' => false,
                'name' => 'Not Doctrine',
                'percent' => 0,
                'doctrine_options' => [],
                'diff' => $this->emptyDiff(),
            ];
        }

        $best['doctrine_options'] = $matches->all();

        if (!$best['matched']) {
            $best['name'] = 'Not Doctrine';
        }

        return $best;
    }

    private function doctrines(bool $includeSupercaps): Collection
    {
        $cacheKey = $includeSupercaps ? 'with-supercaps' : 'without-supercaps';

        if (!array_key_exists($cacheKey, $this->doctrinesCache)) {
            $this->doctrinesCache[$cacheKey] = DoctrineFit::query()
                ->when(!$includeSupercaps, fn ($query) => $query->where('ship_class', '!=', 'supercapital'))
                ->orderBy('name')
                ->get();
        }

        return $this->doctrinesCache[$cacheKey];
    }

    private function normalizeItems(array $items, bool $matchableOnly = false): array
    {
        $normalized = [];

        foreach ($items as $item) {
            $slotGroup = $item['slot_group'] ?? 'Other';

            if ($matchableOnly && !$this->isMatchSlotGroup($slotGroup)) {
                continue;
            }

            $typeId = (int) ($item['type_id'] ?? 0);

            if ($typeId <= 0) {
                continue;
            }

            if (!isset($normalized[$typeId])) {
                $normalized[$typeId] = [
                    'type_id' => $typeId,
                    'type_name' => $item['type_name'] ?? ('Type ' . $typeId),
                    'slot_group' => $item['slot_group'] ?? 'Other',
                    'slot_groups' => [],
                    'display_slot_groups' => [],
                    'quantity' => 0,
                ];
            }

            $quantity = max(1, (int) ($item['quantity'] ?? 1));
            $matchSlotGroup = $this->matchSlotGroup($slotGroup);

            $normalized[$typeId]['quantity'] += $quantity;
            $normalized[$typeId]['slot_groups'][$matchSlotGroup] = ($normalized[$typeId]['slot_groups'][$matchSlotGroup] ?? 0) + $quantity;
            $normalized[$typeId]['display_slot_groups'][$slotGroup] = ($normalized[$typeId]['display_slot_groups'][$slotGroup] ?? 0) + $quantity;
        }

        return $normalized;
    }

    private function isMatchSlotGroup(string $slotGroup): bool
    {
        return in_array($slotGroup, self::MATCH_SLOT_GROUPS, true);
    }

    private function matchSlotGroup(string $slotGroup): string
    {
        if (in_array($slotGroup, ['Drone Bay', 'Fighter Bay', 'Fighter Tubes'], true)) {
            return 'Fighter/Drone Bay';
        }

        return $slotGroup;
    }

    private function diff(array $expected, array $actual): array
    {
        $diff = $this->emptyDiff();

        foreach ($expected as $typeId => $expectedItem) {
            $expectedQuantity = (int) ($expectedItem['quantity'] ?? 0);
            $actualQuantity = (int) ($actual[$typeId]['quantity'] ?? 0);

            if ($actualQuantity === 0) {
                $diff['missing'][] = $this->diffRow($expectedItem, $expectedQuantity, 0);
                continue;
            }

            $availableQuantity = min($expectedQuantity, $actualQuantity);
            $correctQuantity = $this->matchingSlotQuantity($expectedItem, $actual[$typeId]);

            $diff['available'][] = $this->availableRow($expectedItem, $actual[$typeId], $availableQuantity, $correctQuantity);

            if ($correctQuantity > 0) {
                $diff['correct'][] = $this->correctRow($expectedItem, $actual[$typeId], $correctQuantity);
            }

            if ($availableQuantity > $correctQuantity) {
                $diff['misplaced'][] = $this->misplacedRow($expectedItem, $actual[$typeId], $availableQuantity - $correctQuantity);
            }

            if ($actualQuantity < $expectedQuantity) {
                $diff['short'][] = $this->diffRow($expectedItem, $expectedQuantity, $actualQuantity, $actual[$typeId]);
                continue;
            }

            if ($actualQuantity > $expectedQuantity) {
                $diff['over'][] = $this->diffRow($expectedItem, $expectedQuantity, $actualQuantity, $actual[$typeId]);
            }
        }

        foreach ($actual as $typeId => $actualItem) {
            if (isset($expected[$typeId])) {
                continue;
            }

            $actualQuantity = (int) ($actualItem['quantity'] ?? 0);

            if ($actualQuantity > 0) {
                $diff['extra'][] = $this->diffRow($actualItem, 0, $actualQuantity);
            }
        }

        $diff['expected_total'] = $this->totalQuantity($expected);
        $diff['actual_total'] = $this->totalQuantity($actual);

        return $diff;
    }

    private function diffRow(array $item, int $expectedQuantity, int $actualQuantity, ?array $actualItem = null): array
    {
        return [
            'type_id' => (int) ($item['type_id'] ?? 0),
            'type_name' => $item['type_name'] ?? 'Unknown Item',
            'slot_group' => $item['slot_group'] ?? 'Other',
            'doctrine_slot_group' => $this->formatSlotGroups($item),
            'current_slot_group' => $actualItem ? $this->formatSlotGroups($actualItem) : '-',
            'expected' => $expectedQuantity,
            'actual' => $actualQuantity,
            'delta' => $actualQuantity - $expectedQuantity,
        ];
    }

    private function availableRow(array $expectedItem, array $actualItem, int $quantity, int $correctQuantity): array
    {
        return [
            'type_id' => (int) ($expectedItem['type_id'] ?? 0),
            'type_name' => $expectedItem['type_name'] ?? 'Unknown Item',
            'slot_group' => $this->formatSlotGroups($expectedItem),
            'doctrine_slot_group' => $this->formatSlotGroups($expectedItem),
            'current_slot_group' => $this->formatSlotGroups($actualItem),
            'expected' => $quantity,
            'actual' => $quantity,
            'correct' => $correctQuantity,
            'misplaced' => max(0, $quantity - $correctQuantity),
            'delta' => 0,
        ];
    }

    private function correctRow(array $expectedItem, array $actualItem, int $quantity): array
    {
        return [
            'type_id' => (int) ($expectedItem['type_id'] ?? 0),
            'type_name' => $expectedItem['type_name'] ?? 'Unknown Item',
            'slot_group' => $this->formatMatchingSlotGroups($expectedItem, $actualItem),
            'doctrine_slot_group' => $this->formatMatchingSlotGroups($expectedItem, $actualItem),
            'current_slot_group' => $this->formatMatchingSlotGroups($expectedItem, $actualItem),
            'expected' => $quantity,
            'actual' => $quantity,
            'delta' => 0,
        ];
    }

    private function misplacedRow(array $expectedItem, array $actualItem, int $quantity): array
    {
        return [
            'type_id' => (int) ($expectedItem['type_id'] ?? 0),
            'type_name' => $expectedItem['type_name'] ?? 'Unknown Item',
            'slot_group' => $this->formatSlotGroups($expectedItem),
            'doctrine_slot_group' => $this->formatSlotGroups($expectedItem),
            'current_slot_group' => $this->formatSlotGroups($actualItem),
            'expected' => $quantity,
            'actual' => $quantity,
            'delta' => 0,
        ];
    }

    private function matchingSlotQuantity(array $expectedItem, array $actualItem): int
    {
        $matched = 0;

        foreach (($expectedItem['slot_groups'] ?? []) as $group => $quantity) {
            $matched += min((int) $quantity, (int) (($actualItem['slot_groups'] ?? [])[$group] ?? 0));
        }

        return $matched;
    }

    private function formatSlotGroups(array $item): string
    {
        $groups = $item['display_slot_groups'] ?? ($item['slot_groups'] ?? []);

        if (empty($groups)) {
            return $item['slot_group'] ?? 'Other';
        }

        return collect($groups)
            ->map(fn ($quantity, $group) => ((int) $quantity > 1 ? ((int) $quantity . 'x ') : '') . $group)
            ->values()
            ->implode(', ');
    }

    private function formatMatchingSlotGroups(array $expectedItem, array $actualItem): string
    {
        $matched = [];

        foreach (($expectedItem['slot_groups'] ?? []) as $group => $quantity) {
            $matchedQuantity = min((int) $quantity, (int) (($actualItem['slot_groups'] ?? [])[$group] ?? 0));

            if ($matchedQuantity > 0) {
                $matched[$group] = $matchedQuantity;
            }
        }

        if (empty($matched)) {
            return '-';
        }

        return collect($matched)
            ->map(fn ($quantity, $group) => ((int) $quantity > 1 ? ((int) $quantity . 'x ') : '') . $group)
            ->values()
            ->implode(', ');
    }

    private function totalQuantity(array $items): int
    {
        return collect($items)->sum(fn ($item) => (int) ($item['quantity'] ?? 0));
    }

    private function emptyDiff(): array
    {
        return [
            'missing' => [],
            'available' => [],
            'correct' => [],
            'misplaced' => [],
            'short' => [],
            'extra' => [],
            'over' => [],
            'expected_total' => 0,
            'actual_total' => 0,
        ];
    }
}
