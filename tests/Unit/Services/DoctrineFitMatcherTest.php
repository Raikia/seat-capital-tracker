<?php

namespace Raikia\SeatCapitalTracker\Tests\Unit\Services;

use Raikia\SeatCapitalTracker\Models\DoctrineFit;
use Raikia\SeatCapitalTracker\Services\DoctrineFitMatcher;
use Raikia\SeatCapitalTracker\Tests\TestCase;

class DoctrineFitMatcherTest extends TestCase
{
    public function test_it_distinguishes_missing_doctrine_from_failed_doctrine_match(): void
    {
        $match = app(DoctrineFitMatcher::class)->bestMatch([
            'type_id' => 24483,
            'fit_items' => [],
        ], true);

        $this->assertFalse($match['has_doctrine']);
        $this->assertFalse($match['matched']);
        $this->assertSame('No Doctrine', $match['name']);
    }

    public function test_it_ignores_cargo_when_calculating_match_percent(): void
    {
        $this->createDoctrine([
            ['type_id' => 2048, 'type_name' => 'Damage Control II', 'quantity' => 1, 'slot_group' => 'Low Slots'],
            ['type_id' => 28668, 'type_name' => 'Nanite Repair Paste', 'quantity' => 250, 'slot_group' => 'Cargo'],
        ]);

        $match = app(DoctrineFitMatcher::class)->bestMatch([
            'type_id' => 24483,
            'fit_items' => [
                ['type_id' => 2048, 'type_name' => 'Damage Control II', 'quantity' => 1, 'slot_group' => 'Low Slots'],
            ],
        ], true);

        $this->assertTrue($match['matched']);
        $this->assertSame(100, $match['percent']);
    }

    public function test_it_treats_fighter_bay_and_fighter_tubes_as_equivalent(): void
    {
        $this->createDoctrine([
            ['type_id' => 32340, 'type_name' => 'Templar I', 'quantity' => 17, 'slot_group' => 'Fighter Bay'],
        ]);

        $match = app(DoctrineFitMatcher::class)->bestMatch([
            'type_id' => 24483,
            'fit_items' => [
                ['type_id' => 32340, 'type_name' => 'Templar I', 'quantity' => 17, 'slot_group' => 'Fighter Tubes'],
            ],
        ], true);

        $this->assertTrue($match['matched']);
        $this->assertSame(100, $match['percent']);
    }

    private function createDoctrine(array $items): DoctrineFit
    {
        return DoctrineFit::query()->create([
            'name' => 'Speed Demon',
            'ship_type_id' => 24483,
            'ship_type_name' => 'Nidhoggur',
            'ship_group_id' => 547,
            'ship_class' => 'capital',
            'eft_text' => '[Nidhoggur, Speed Demon]',
            'parsed_fit' => [
                'items' => $items,
            ],
        ]);
    }
}
