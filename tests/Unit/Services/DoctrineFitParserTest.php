<?php

namespace Raikia\SeatCapitalTracker\Tests\Unit\Services;

use Raikia\SeatCapitalTracker\Services\DoctrineFitParser;
use Raikia\SeatCapitalTracker\Services\EveAssetFlagMapper;
use Raikia\SeatCapitalTracker\Tests\TestCase;

class DoctrineFitParserTest extends TestCase
{
    public function test_it_parses_standard_eft_sections_without_slot_headers(): void
    {
        $this->seedType(24483, 'Nidhoggur', 547);
        $this->seedType(2048, 'Damage Control II', 60);
        $this->seedType(41212, '10000MN Afterburner I', 46);
        $this->seedType(14134, "'Vehemence' Compact Large EMP Smartbomb", 72);
        $this->seedType(31055, 'Capital Trimark Armor Pump I', 773);
        $this->seedType(32340, 'Templar I', 1023);
        $this->seedType(28668, 'Nanite Repair Paste', 86);

        $fit = <<<EFT
[Nidhoggur, Solo Niddy]
Damage Control II

10000MN Afterburner I

'Vehemence' Compact Large EMP Smartbomb

Capital Trimark Armor Pump I

Templar I x17
Nanite Repair Paste x250
EFT;

        $parsed = (new DoctrineFitParser(new EveAssetFlagMapper()))->parse($fit);
        $items = collect($parsed['items'])->keyBy('type_name');

        $this->assertSame('Solo Niddy', $parsed['name']);
        $this->assertSame('Nidhoggur', $parsed['ship_type_name']);
        $this->assertSame('Low Slots', $items['Damage Control II']['slot_group']);
        $this->assertSame('Medium Slots', $items['10000MN Afterburner I']['slot_group']);
        $this->assertSame('High Slots', $items["'Vehemence' Compact Large EMP Smartbomb"]['slot_group']);
        $this->assertSame('Rigs', $items['Capital Trimark Armor Pump I']['slot_group']);
        $this->assertSame('Fighter Bay', $items['Templar I']['slot_group']);
        $this->assertSame(17, $items['Templar I']['quantity']);
        $this->assertSame('Cargo', $items['Nanite Repair Paste']['slot_group']);
        $this->assertSame(250, $items['Nanite Repair Paste']['quantity']);
    }

    public function test_it_treats_comma_separated_loaded_charges_as_cargo(): void
    {
        $this->seedType(24483, 'Nidhoggur', 547);
        $this->seedType(3331, 'Small Ancillary Armor Repairer', 60);
        $this->seedType(28668, 'Nanite Repair Paste', 86);

        $fit = <<<EFT
[Nidhoggur, Loaded Charge Fit]
Small Ancillary Armor Repairer, Nanite Repair Paste
EFT;

        $parsed = (new DoctrineFitParser(new EveAssetFlagMapper()))->parse($fit);
        $items = collect($parsed['items'])->keyBy(fn (array $item) => $item['type_name'] . ':' . $item['slot_group']);

        $this->assertSame('Low Slots', $items['Small Ancillary Armor Repairer:Low Slots']['slot_group']);
        $this->assertSame('Cargo', $items['Nanite Repair Paste:Cargo']['slot_group']);
    }
}
