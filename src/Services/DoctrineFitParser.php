<?php

namespace Raikia\SeatCapitalTracker\Services;

use Seat\Eveapi\Models\Sde\InvType;

class DoctrineFitParser
{
    private EveAssetFlagMapper $flagMapper;

    public function __construct(EveAssetFlagMapper $flagMapper)
    {
        $this->flagMapper = $flagMapper;
    }

    public function parse(string $eftText, ?string $name = null): array
    {
        $lines = collect(preg_split('/\r\n|\r|\n/', $eftText))
            ->map(fn ($line) => trim($line))
            ->values();

        $header = $lines->first(fn ($line) => preg_match('/^\[(.+?)(?:,\s*(.*?))?\]$/', $line));

        if (!$header || !preg_match('/^\[(.+?)(?:,\s*(.*?))?\]$/', $header, $matches)) {
            throw new \InvalidArgumentException('The EFT fit must start with a ship header like [Phoenix, Doctrine Name].');
        }

        $shipType = $this->resolveType(trim($matches[1]));

        if (!$shipType || !array_key_exists((int) $shipType->groupID, CapitalShipCatalog::SHIP_GROUPS)) {
            throw new \InvalidArgumentException('The EFT fit ship must be a capital or supercapital hull.');
        }

        $items = [];
        $skipped = [];
        $sectionIndex = 0;
        $previousLineWasBlank = false;
        $passedHeader = false;
        $sectionHasItems = false;
        $explicitSlotGroup = null;

        foreach ($lines as $lineNumber => $line) {
            if ($line === $header) {
                $passedHeader = true;
                continue;
            }

            if (!$passedHeader) {
                continue;
            }

            if ($line === '') {
                if ($explicitSlotGroup !== null) {
                    $explicitSlotGroup = null;
                    $sectionHasItems = false;
                    $previousLineWasBlank = true;
                    continue;
                }

                if (!$previousLineWasBlank && $sectionHasItems) {
                    $sectionIndex++;
                    $sectionHasItems = false;
                }

                $previousLineWasBlank = true;
                continue;
            }

            $previousLineWasBlank = false;

            $sectionLabel = $this->explicitSlotGroup($line);

            if ($sectionLabel !== null) {
                $explicitSlotGroup = $sectionLabel;
                $sectionHasItems = false;
                continue;
            }

            if ($this->isIgnoredLine($line)) {
                continue;
            }

            foreach ($this->lineItems($line) as $lineItem) {
                [$itemName, $quantity, $slotOverride] = $lineItem;
                $type = $this->resolveType($itemName);

                if (!$type) {
                    $skipped[] = [
                        'line' => $line,
                        'line_number' => $lineNumber + 1,
                        'reason' => 'No published type matched "' . $itemName . '".',
                    ];
                    continue;
                }

                $slotGroup = $slotOverride ?: ($explicitSlotGroup ?: $this->slotGroupForSection($sectionIndex, $type));
                $typeId = (int) $type->typeID;
                $key = $typeId . ':' . $slotGroup;

                if (!isset($items[$key])) {
                    $items[$key] = [
                        'type_id' => $typeId,
                        'type_name' => $type->typeName,
                        'quantity' => 0,
                        'slot_group' => $slotGroup,
                    ];
                }

                $items[$key]['quantity'] += max(1, (int) $quantity);
                $sectionHasItems = true;
            }
        }

        $fitName = trim((string) ($name ?: ($matches[2] ?? '')));
        $fitName = $fitName !== '' ? $fitName : (($shipType->typeName ?? 'Capital') . ' Doctrine');

        return [
            'name' => $fitName,
            'ship_type_id' => (int) $shipType->typeID,
            'ship_type_name' => $shipType->typeName,
            'ship_group_id' => (int) $shipType->groupID,
            'ship_class' => CapitalShipCatalog::SHIP_GROUPS[(int) $shipType->groupID] ?? 'capital',
            'items' => array_values($items),
            'validation' => [
                'skipped' => $skipped,
                'skipped_lines' => count($skipped),
                'valid_items' => count($items),
            ],
        ];
    }

    private function lineItems(string $line): array
    {
        $items = [];

        foreach (explode(',', $line) as $part) {
            [$name, $quantity] = $this->parseItem(trim($part));

            if ($name !== '') {
                $items[] = [$name, $quantity, count($items) > 0 ? 'Cargo' : null];
            }
        }

        return $items;
    }

    private function parseItem(string $line): array
    {
        $line = preg_replace('/\s+/', ' ', $line);

        if (preg_match('/^(.+?)\s+x\s*(\d+)$/i', $line, $matches)) {
            return [trim($matches[1]), (int) $matches[2]];
        }

        if (preg_match('/^(\d+)\s*x\s+(.+)$/i', $line, $matches)) {
            return [trim($matches[2]), (int) $matches[1]];
        }

        if (preg_match('/^(.+?)\s+(\d+)$/', $line, $matches)) {
            return [trim($matches[1]), (int) $matches[2]];
        }

        return [$line, 1];
    }

    private function resolveType(string $name): ?InvType
    {
        if ($name === '') {
            return null;
        }

        return InvType::query()
            ->with('group')
            ->where('typeName', $name)
            ->where('published', true)
            ->first();
    }

    private function slotGroupForSection(int $sectionIndex, InvType $type): string
    {
        if ($sectionIndex >= 4) {
            return $this->bottomSlotGroup($type);
        }

        return [
            0 => 'Low Slots',
            1 => 'Medium Slots',
            2 => 'High Slots',
            3 => 'Rigs',
        ][$sectionIndex] ?? 'Other';
    }

    private function bottomSlotGroup(InvType $type): string
    {
        $groupName = mb_strtolower((string) optional($type->group)->groupName);

        if (str_contains($groupName, 'fighter')) {
            return 'Fighter Bay';
        }

        if (str_contains($groupName, 'drone')) {
            return 'Drone Bay';
        }

        return 'Cargo';
    }

    private function explicitSlotGroup(string $line): ?string
    {
        $label = preg_match('/^\[(.+)\]$/', $line, $matches) ? $matches[1] : $line;
        $label = $this->flagMapper->canonicalSectionLabel($label);

        return $this->flagMapper->isKnownFitSection($label) ? $label : null;
    }

    private function isIgnoredLine(string $line): bool
    {
        return in_array(strtolower($line), [
            '[empty high slot]',
            '[empty med slot]',
            '[empty low slot]',
            '[empty rig slot]',
            '[empty subsystem slot]',
            '[empty drone bay]',
        ], true);
    }
}
