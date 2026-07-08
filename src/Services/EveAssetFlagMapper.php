<?php

namespace Raikia\SeatCapitalTracker\Services;

class EveAssetFlagMapper
{
    public const FIT_SECTION_ORDER = [
        'High Slots',
        'Medium Slots',
        'Low Slots',
        'Rigs',
        'Service Slots',
        'Subsystem Slots',
        'Fighter Tubes',
        'Cargo',
        'Fleet Hangar',
        'Ammo Hold',
        'Fuel Bay',
        'Drone Bay',
        'Fighter Bay',
        'Ship Maintenance Bay',
        'Corporation Hangar',
        'Infrastructure Hangar',
        'Asset Safety',
        'Deliveries',
        'Other',
    ];

    public function slotGroup($flag): string
    {
        $flagName = is_string($flag) ? trim($flag) : '';
        $flagNumber = is_numeric($flag) ? (int) $flag : null;

        if (preg_match('/^HiSlot\d+$/i', $flagName) || ($flagNumber !== null && $flagNumber >= 27 && $flagNumber <= 34)) {
            return 'High Slots';
        }

        if (preg_match('/^MedSlot\d+$/i', $flagName) || ($flagNumber !== null && $flagNumber >= 19 && $flagNumber <= 26)) {
            return 'Medium Slots';
        }

        if (preg_match('/^LoSlot\d+$/i', $flagName) || ($flagNumber !== null && $flagNumber >= 11 && $flagNumber <= 18)) {
            return 'Low Slots';
        }

        if (preg_match('/^RigSlot\d+$/i', $flagName) || ($flagNumber !== null && $flagNumber >= 92 && $flagNumber <= 99)) {
            return 'Rigs';
        }

        if (preg_match('/^ServiceSlot\d+$/i', $flagName) || ($flagNumber !== null && $flagNumber >= 164 && $flagNumber <= 171)) {
            return 'Service Slots';
        }

        if (preg_match('/^SubSystemSlot\d+$/i', $flagName) || ($flagNumber !== null && $flagNumber >= 125 && $flagNumber <= 132)) {
            return 'Subsystem Slots';
        }

        if (preg_match('/^FighterTube\d+$/i', $flagName)) {
            return 'Fighter Tubes';
        }

        $knownFlags = [
            'Cargo' => 'Cargo',
            'DroneBay' => 'Drone Bay',
            'FighterBay' => 'Fighter Bay',
            'FleetHangar' => 'Fleet Hangar',
            'SpecializedAmmoHold' => 'Ammo Hold',
            'SpecializedFuelBay' => 'Fuel Bay',
            'ShipHangar' => 'Ship Maintenance Bay',
            'ShipMaintenanceBay' => 'Ship Maintenance Bay',
            'CorpSAG1' => 'Corporation Hangar',
            'CorpSAG2' => 'Corporation Hangar',
            'CorpSAG3' => 'Corporation Hangar',
            'CorpSAG4' => 'Corporation Hangar',
            'CorpSAG5' => 'Corporation Hangar',
            'CorpSAG6' => 'Corporation Hangar',
            'CorpSAG7' => 'Corporation Hangar',
            'InfrastructureHangar' => 'Infrastructure Hangar',
            'AssetSafety' => 'Asset Safety',
            'Deliveries' => 'Deliveries',
        ];

        foreach ($knownFlags as $knownFlag => $label) {
            if (strcasecmp($flagName, $knownFlag) === 0) {
                return $label;
            }
        }

        $knownNumbers = [
            5 => 'Cargo',
            87 => 'Drone Bay',
            133 => 'Fuel Bay',
            155 => 'Fleet Hangar',
            158 => 'Fighter Bay',
        ];

        if ($flagNumber !== null && isset($knownNumbers[$flagNumber])) {
            return $knownNumbers[$flagNumber];
        }

        if ($flagName !== '') {
            return $this->humanizeFlag($flagName);
        }

        return 'Other';
    }

    public function isKnownFitSection(string $label): bool
    {
        return in_array($this->canonicalSectionLabel($label), self::FIT_SECTION_ORDER, true);
    }

    public function canonicalSectionLabel(string $label): string
    {
        $label = trim($label);
        $label = preg_replace('/^\[(.*)\]$/', '$1', $label);
        $normalized = strtolower(preg_replace('/[^a-z0-9]+/i', '', (string) $label));

        $aliases = [
            'highslots' => 'High Slots',
            'highslot' => 'High Slots',
            'highpower' => 'High Slots',
            'mediumslots' => 'Medium Slots',
            'mediumslot' => 'Medium Slots',
            'medslots' => 'Medium Slots',
            'medslot' => 'Medium Slots',
            'mediumpower' => 'Medium Slots',
            'lowslots' => 'Low Slots',
            'lowslot' => 'Low Slots',
            'lowpower' => 'Low Slots',
            'rigs' => 'Rigs',
            'rigslot' => 'Rigs',
            'serviceslots' => 'Service Slots',
            'serviceslot' => 'Service Slots',
            'subsystemslots' => 'Subsystem Slots',
            'subsystemslot' => 'Subsystem Slots',
            'fightertubes' => 'Fighter Tubes',
            'fightertube' => 'Fighter Tubes',
            'cargo' => 'Cargo',
            'charges' => 'Cargo',
            'fleethangar' => 'Fleet Hangar',
            'ammohold' => 'Ammo Hold',
            'fuelbay' => 'Fuel Bay',
            'dronebay' => 'Drone Bay',
            'drones' => 'Drone Bay',
            'fighterbay' => 'Fighter Bay',
            'fighters' => 'Fighter Bay',
            'shipmaintenancebay' => 'Ship Maintenance Bay',
            'shiphangar' => 'Ship Maintenance Bay',
            'corporationhangar' => 'Corporation Hangar',
            'corphangar' => 'Corporation Hangar',
            'infrastructurehangar' => 'Infrastructure Hangar',
            'assetsafety' => 'Asset Safety',
            'deliveries' => 'Deliveries',
            'other' => 'Other',
        ];

        return $aliases[$normalized] ?? $label;
    }

    private function humanizeFlag(string $flag): string
    {
        $label = preg_replace('/(?<!^)([A-Z])/', ' $1', $flag);
        $label = preg_replace('/\s+/', ' ', (string) $label);

        return trim($label) ?: 'Other';
    }
}
