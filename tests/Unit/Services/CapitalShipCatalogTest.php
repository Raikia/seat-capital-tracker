<?php

namespace Raikia\SeatCapitalTracker\Tests\Unit\Services;

use Raikia\SeatCapitalTracker\Services\CapitalShipCatalog;
use Raikia\SeatCapitalTracker\Tests\TestCase;

class CapitalShipCatalogTest extends TestCase
{
    public function test_it_classifies_hull_categories_from_the_backend_catalog(): void
    {
        $catalog = new CapitalShipCatalog();

        $this->assertSame('command_carrier', $catalog->categoryForHull(['group_id' => 5120])['key']);
        $this->assertSame('dread_lancer', $catalog->categoryForHull(['group_id' => 4594])['key']);
        $this->assertSame('dread_haw', $catalog->categoryForHull([
            'group_id' => 485,
            'dread_weapon_profile' => ['type' => 'haw'],
        ])['key']);
        $this->assertSame('dread_anticap', $catalog->categoryForHull([
            'group_id' => 485,
            'dread_weapon_profile' => ['type' => 'anti_cap'],
        ])['key']);
    }

    public function test_default_fleet_categories_exclude_supers_and_industrial_hulls(): void
    {
        $defaults = collect((new CapitalShipCatalog())->hullCategories())
            ->where('default', true)
            ->pluck('key')
            ->values()
            ->all();

        $this->assertContains('carrier', $defaults);
        $this->assertContains('command_carrier', $defaults);
        $this->assertContains('fax', $defaults);
        $this->assertContains('dread_lancer', $defaults);
        $this->assertNotContains('supercarrier', $defaults);
        $this->assertNotContains('titan', $defaults);
        $this->assertNotContains('rorqual', $defaults);
        $this->assertNotContains('freighter', $defaults);
        $this->assertNotContains('jump_freighter', $defaults);
    }
}
