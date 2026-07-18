<?php

namespace Raikia\SeatCapitalTracker\Tests\Unit\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Raikia\SeatCapitalTracker\Models\CapitalTrackerSetting;
use Raikia\SeatCapitalTracker\Models\CapitalTrackerSnapshot;
use Raikia\SeatCapitalTracker\Models\TrackedEntity;
use Raikia\SeatCapitalTracker\Services\CapitalPilotDashboard;
use Raikia\SeatCapitalTracker\Services\CapitalTrackerSnapshotRepository;
use Raikia\SeatCapitalTracker\Tests\TestCase;

class CapitalPilotDashboardTest extends TestCase
{
    public function test_it_only_includes_associated_alts_when_the_setting_is_enabled(): void
    {
        $this->seedCapitalDashboardFixtures();

        CapitalTrackerSetting::setBool(CapitalTrackerSetting::INCLUDE_ASSOCIATED_ALTS, false);
        $uncheckedHulls = app(CapitalPilotDashboard::class)->hulls(new Request(), true);

        $this->assertSame(['Tracked Capital Pilot'], $uncheckedHulls->pluck('character_name')->all());

        CapitalTrackerSetting::setBool(CapitalTrackerSetting::INCLUDE_ASSOCIATED_ALTS, true);
        $checkedHulls = app(CapitalPilotDashboard::class)->hulls(new Request(), true);

        $this->assertSame([
            'Out Of Corp Capital Alt',
            'Tracked Capital Pilot',
        ], $checkedHulls->pluck('character_name')->sort()->values()->all());
    }

    public function test_fleet_helper_resolves_pasted_characters_to_all_account_capitals_regardless_of_tracked_groups(): void
    {
        $this->seedCapitalDashboardFixtures();
        CapitalTrackerSetting::setBool(CapitalTrackerSetting::INCLUDE_ASSOCIATED_ALTS, false);

        $result = app(CapitalPilotDashboard::class)->fleetHelper([
            'Tracked Subcap Main',
            'Not In Seat',
        ], true);

        $this->assertSame(2, $result['requested']);
        $this->assertSame(1, $result['matched']);
        $this->assertSame(1, $result['accounts']);
        $this->assertSame(['Not In Seat'], $result['unmatched']);
        $this->assertSame(['Out Of Corp Capital Alt'], collect($result['hulls'])->pluck('character_name')->all());
    }

    public function test_dashboard_snapshot_refresh_caches_only_dashboard_rows(): void
    {
        $this->seedCapitalDashboardFixtures();
        CapitalTrackerSetting::setBool(CapitalTrackerSetting::INCLUDE_ASSOCIATED_ALTS, true);

        $snapshot = app(CapitalTrackerSnapshotRepository::class)->refresh();

        $this->assertInstanceOf(CapitalTrackerSnapshot::class, $snapshot);
        $this->assertNotNull($snapshot->completed_at);

        $data = app(CapitalTrackerSnapshotRepository::class)->dashboardData(true);

        $this->assertSame(2, $data['summary']['total_hulls']);
        $this->assertSame([
            'Out Of Corp Capital Alt',
            'Tracked Capital Pilot',
        ], $data['hulls']->pluck('character_name')->sort()->values()->all());
        $this->assertArrayNotHasKey('doctrine_options', $data['hulls']->first()['doctrine_match']);
        $this->assertArrayNotHasKey('diff', $data['hulls']->first()['doctrine_match']);
        $this->assertArrayNotHasKey('fit_items', $data['hulls']->first());

        $this->assertArrayNotHasKey('account_hulls', $snapshot->payload['with_supercaps']);
        $this->assertArrayHasKey('fleet_hulls', $snapshot->payload['with_supercaps']);
        $this->assertSame([
            'Out Of Corp Capital Alt',
            'Tracked Capital Pilot',
        ], collect($snapshot->payload['with_supercaps']['fleet_hulls'])->pluck('character_name')->sort()->values()->all());
        $this->assertArrayNotHasKey('fit_items', $snapshot->payload['with_supercaps']['fleet_hulls'][0]);
    }

    public function test_fleet_helper_uses_cached_snapshot_fleet_hulls(): void
    {
        $this->seedCapitalDashboardFixtures();
        CapitalTrackerSetting::setBool(CapitalTrackerSetting::INCLUDE_ASSOCIATED_ALTS, false);

        app(CapitalTrackerSnapshotRepository::class)->refresh();

        DB::table('character_assets')
            ->where('item_id', 20001)
            ->delete();

        $result = app(CapitalTrackerSnapshotRepository::class)->fleetHelper([
            'Tracked Subcap Main',
        ], true);

        $this->assertTrue($result['snapshot_ready']);
        $this->assertSame(1, $result['requested']);
        $this->assertSame(1, $result['matched']);
        $this->assertSame(['Out Of Corp Capital Alt'], collect($result['hulls'])->pluck('character_name')->all());
    }

    public function test_fleet_helper_marks_same_character_fleet_composition_ship_as_exchange(): void
    {
        $this->seedCapitalDashboardFixtures();
        CapitalTrackerSetting::setBool(CapitalTrackerSetting::INCLUDE_ASSOCIATED_ALTS, true);

        app(CapitalTrackerSnapshotRepository::class)->refresh();

        $result = app(CapitalTrackerSnapshotRepository::class)->fleetHelper([
            'Tracked Capital Pilot',
        ], true, [
            [
                'name' => 'Tracked Capital Pilot',
                'location' => 'Z-XMUC (Docked)',
                'ship_type' => 'Eris',
                'ship_class' => 'Interdictor',
            ],
        ]);

        $hull = collect($result['hulls'])->firstWhere('character_name', 'Tracked Capital Pilot');

        $this->assertNotNull($hull);
        $this->assertSame('Eris', $hull['fleet_sacrifice']['ship_type']);
        $this->assertSame('Interdictor', $hull['fleet_sacrifice']['ship_class']);
        $this->assertSame('Z-XMUC (Docked)', $hull['fleet_sacrifice']['location']);
    }

    private function seedCapitalDashboardFixtures(): void
    {
        $this->seedType(24483, 'Nidhoggur', 547);
        $this->seedType(9001, 'Carrier Skill', 60);

        DB::table('dgmTypeAttributes')->insert([
            ['typeID' => 24483, 'attributeID' => 182, 'valueInt' => 9001, 'valueFloat' => null],
            ['typeID' => 24483, 'attributeID' => 277, 'valueInt' => 1, 'valueFloat' => null],
        ]);

        TrackedEntity::query()->create([
            'entity_id' => 100,
            'entity_type' => TrackedEntity::TYPE_CORPORATION,
            'name' => 'Tracked Corp',
        ]);

        DB::table('users')->insert([
            ['id' => 1, 'name' => 'Tracked Subcap Main', 'main_character_id' => 1, 'active' => true, 'admin' => false, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Tracked Capital Pilot', 'main_character_id' => 3, 'active' => true, 'admin' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('character_infos')->insert([
            ['character_id' => 1, 'name' => 'Tracked Subcap Main', 'created_at' => now(), 'updated_at' => now()],
            ['character_id' => 2, 'name' => 'Out Of Corp Capital Alt', 'created_at' => now(), 'updated_at' => now()],
            ['character_id' => 3, 'name' => 'Tracked Capital Pilot', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('refresh_tokens')->insert([
            ['character_id' => 1, 'user_id' => 1, 'version' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['character_id' => 2, 'user_id' => 1, 'version' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['character_id' => 3, 'user_id' => 2, 'version' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('character_affiliations')->insert([
            ['character_id' => 1, 'corporation_id' => 100, 'alliance_id' => null, 'created_at' => now(), 'updated_at' => now()],
            ['character_id' => 2, 'corporation_id' => 200, 'alliance_id' => null, 'created_at' => now(), 'updated_at' => now()],
            ['character_id' => 3, 'corporation_id' => 100, 'alliance_id' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('universe_names')->insert([
            ['entity_id' => 100, 'name' => 'Tracked Corp', 'category' => 'corporation', 'created_at' => now(), 'updated_at' => now()],
            ['entity_id' => 200, 'name' => 'Other Corp', 'category' => 'corporation', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('character_skills')->insert([
            ['character_id' => 1, 'skill_id' => 9001, 'trained_skill_level' => 1, 'active_skill_level' => 1, 'skillpoints_in_skill' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['character_id' => 2, 'skill_id' => 9001, 'trained_skill_level' => 1, 'active_skill_level' => 1, 'skillpoints_in_skill' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['character_id' => 3, 'skill_id' => 9001, 'trained_skill_level' => 1, 'active_skill_level' => 1, 'skillpoints_in_skill' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('character_assets')->insert([
            $this->capitalAsset(20001, 2, 'Alt Nidhoggur'),
            $this->capitalAsset(30001, 3, 'Tracked Nidhoggur'),
        ]);
    }

    private function capitalAsset(int $itemId, int $characterId, string $name): array
    {
        return [
            'item_id' => $itemId,
            'character_id' => $characterId,
            'type_id' => 24483,
            'quantity' => 1,
            'location_id' => 30000142,
            'location_type' => 'solar_system',
            'location_flag' => 'Hangar',
            'is_singleton' => true,
            'is_blueprint_copy' => null,
            'map_id' => 30000142,
            'map_name' => 'Jita',
            'name' => $name,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
