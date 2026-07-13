<?php

namespace Raikia\SeatCapitalTracker\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

trait CreatesDatabaseSchema
{
    protected function createDatabaseSchema(): void
    {
        $this->dropKnownTables();

        Schema::create('capital_tracker_entities', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('entity_id');
            $table->string('entity_type', 32);
            $table->string('name')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['entity_id', 'entity_type']);
            $table->index('entity_type');
        });

        Schema::create('capital_tracker_doctrine_fits', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->unsignedBigInteger('ship_type_id');
            $table->string('ship_type_name');
            $table->unsignedInteger('ship_group_id');
            $table->string('ship_class');
            $table->mediumText('eft_text');
            $table->json('parsed_fit');
            $table->string('source_type', 64)->nullable();
            $table->unsignedBigInteger('source_doctrine_id')->nullable();
            $table->string('source_doctrine_name')->nullable();
            $table->unsignedBigInteger('source_fitting_id')->nullable();
            $table->timestamp('source_synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('capital_tracker_linked_doctrines', function (Blueprint $table) {
            $table->increments('id');
            $table->string('source_type', 64);
            $table->unsignedBigInteger('source_doctrine_id');
            $table->string('source_doctrine_name');
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('capital_tracker_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('capital_tracker_snapshots', function (Blueprint $table) {
            $table->increments('id');
            $table->string('key')->unique();
            $table->longText('payload')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->unsignedBigInteger('main_character_id')->nullable();
            $table->boolean('active')->default(true);
            $table->boolean('admin')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('character_infos', function (Blueprint $table) {
            $table->unsignedBigInteger('character_id')->primary();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('refresh_tokens', function (Blueprint $table) {
            $table->unsignedBigInteger('character_id')->primary();
            $table->unsignedInteger('user_id');
            $table->integer('version')->default(2);
            $table->string('character_owner_hash')->nullable();
            $table->text('refresh_token')->nullable();
            $table->string('scopes_profile')->nullable();
            $table->json('scopes')->nullable();
            $table->timestamp('expires_on')->nullable();
            $table->text('token')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('character_affiliations', function (Blueprint $table) {
            $table->unsignedBigInteger('character_id')->primary();
            $table->unsignedBigInteger('corporation_id')->nullable();
            $table->unsignedBigInteger('alliance_id')->nullable();
            $table->timestamps();
        });

        Schema::create('character_skills', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('character_id');
            $table->unsignedBigInteger('skill_id');
            $table->unsignedInteger('trained_skill_level')->default(0);
            $table->unsignedInteger('active_skill_level')->default(0);
            $table->unsignedBigInteger('skillpoints_in_skill')->default(0);
            $table->timestamps();
        });

        Schema::create('character_assets', function (Blueprint $table) {
            $table->unsignedBigInteger('item_id')->primary();
            $table->unsignedBigInteger('character_id');
            $table->unsignedBigInteger('type_id');
            $table->bigInteger('quantity')->default(1);
            $table->unsignedBigInteger('location_id')->nullable();
            $table->string('location_type')->nullable();
            $table->string('location_flag')->nullable();
            $table->boolean('is_singleton')->default(false);
            $table->boolean('is_blueprint_copy')->nullable();
            $table->double('x')->nullable();
            $table->double('y')->nullable();
            $table->double('z')->nullable();
            $table->unsignedBigInteger('map_id')->nullable();
            $table->string('map_name')->nullable();
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::create('character_locations', function (Blueprint $table) {
            $table->unsignedBigInteger('character_id')->primary();
            $table->unsignedBigInteger('solar_system_id')->nullable();
            $table->unsignedBigInteger('station_id')->nullable();
            $table->unsignedBigInteger('structure_id')->nullable();
            $table->timestamps();
        });

        Schema::create('character_ships', function (Blueprint $table) {
            $table->unsignedBigInteger('character_id')->primary();
            $table->unsignedBigInteger('ship_item_id')->nullable();
            $table->unsignedBigInteger('ship_type_id')->nullable();
            $table->string('ship_name')->nullable();
            $table->timestamps();
        });

        Schema::create('universe_names', function (Blueprint $table) {
            $table->unsignedBigInteger('entity_id')->primary();
            $table->string('name')->nullable();
            $table->string('category')->nullable();
            $table->timestamps();
        });

        Schema::create('solar_systems', function (Blueprint $table) {
            $table->unsignedBigInteger('system_id')->primary();
            $table->unsignedBigInteger('constellation_id')->nullable();
            $table->unsignedBigInteger('region_id')->nullable();
            $table->string('name')->nullable();
            $table->double('security')->nullable();
            $table->timestamps();
        });

        Schema::create('regions', function (Blueprint $table) {
            $table->unsignedBigInteger('region_id')->primary();
            $table->string('name')->nullable();
            $table->timestamps();
        });

        Schema::create('universe_stations', function (Blueprint $table) {
            $table->unsignedBigInteger('station_id')->primary();
            $table->string('name')->nullable();
            $table->unsignedBigInteger('solar_system_id')->nullable();
            $table->timestamps();
        });

        Schema::create('universe_structures', function (Blueprint $table) {
            $table->unsignedBigInteger('structure_id')->primary();
            $table->string('name')->nullable();
            $table->unsignedBigInteger('solar_system_id')->nullable();
            $table->timestamps();
        });

        Schema::create('staStations', function (Blueprint $table) {
            $table->unsignedBigInteger('stationID')->primary();
            $table->string('stationName')->nullable();
            $table->unsignedBigInteger('solarSystemID')->nullable();
            $table->unsignedBigInteger('stationTypeID')->nullable();
        });

        Schema::create('invCategories', function (Blueprint $table) {
            $table->bigInteger('categoryID')->primary();
            $table->string('categoryName')->nullable();
            $table->boolean('published')->default(true);
        });

        Schema::create('invGroups', function (Blueprint $table) {
            $table->bigInteger('groupID')->primary();
            $table->bigInteger('categoryID')->nullable();
            $table->string('groupName')->nullable();
            $table->boolean('published')->default(true);
        });

        Schema::create('invTypes', function (Blueprint $table) {
            $table->bigInteger('typeID')->primary();
            $table->bigInteger('groupID')->nullable();
            $table->string('typeName')->nullable();
            $table->text('description')->nullable();
            $table->double('mass')->nullable();
            $table->double('volume')->nullable();
            $table->double('capacity')->nullable();
            $table->integer('portionSize')->nullable();
            $table->integer('raceID')->nullable();
            $table->double('basePrice')->nullable();
            $table->boolean('published')->default(true);
            $table->bigInteger('marketGroupID')->nullable();
            $table->integer('iconID')->nullable();
            $table->integer('soundID')->nullable();
            $table->integer('graphicID')->nullable();
        });

        Schema::create('dgmTypeAttributes', function (Blueprint $table) {
            $table->bigInteger('typeID');
            $table->bigInteger('attributeID');
            $table->double('valueFloat')->nullable();
            $table->bigInteger('valueInt')->nullable();
        });
    }

    protected function seedSde(): void
    {
        \DB::table('invCategories')->insert([
            ['categoryID' => 6, 'categoryName' => 'Ship', 'published' => true],
            ['categoryID' => 7, 'categoryName' => 'Module', 'published' => true],
            ['categoryID' => 8, 'categoryName' => 'Charge', 'published' => true],
            ['categoryID' => 18, 'categoryName' => 'Drone', 'published' => true],
        ]);

        \DB::table('invGroups')->insert([
            ['groupID' => 547, 'categoryID' => 6, 'groupName' => 'Carrier', 'published' => true],
            ['groupID' => 60, 'categoryID' => 7, 'groupName' => 'Damage Control', 'published' => true],
            ['groupID' => 46, 'categoryID' => 7, 'groupName' => 'Propulsion Module', 'published' => true],
            ['groupID' => 72, 'categoryID' => 7, 'groupName' => 'Smart Bomb', 'published' => true],
            ['groupID' => 773, 'categoryID' => 7, 'groupName' => 'Rig Armor', 'published' => true],
            ['groupID' => 1023, 'categoryID' => 18, 'groupName' => 'Fighter Squadron', 'published' => true],
            ['groupID' => 86, 'categoryID' => 8, 'groupName' => 'Nanite Repair Paste', 'published' => true],
        ]);

        \DB::table('solar_systems')->insert([
            ['system_id' => 30000142, 'constellation_id' => 1, 'region_id' => 1, 'name' => 'Jita', 'security' => 0.9],
        ]);

        \DB::table('regions')->insert([
            ['region_id' => 1, 'name' => 'The Forge'],
        ]);
    }

    protected function seedType(int $typeId, string $typeName, int $groupId): void
    {
        \DB::table('invTypes')->insert([
            'typeID' => $typeId,
            'groupID' => $groupId,
            'typeName' => $typeName,
            'description' => '',
            'mass' => 0,
            'volume' => 0,
            'capacity' => 0,
            'portionSize' => 1,
            'raceID' => null,
            'basePrice' => 0,
            'published' => true,
            'marketGroupID' => 1,
            'iconID' => null,
            'soundID' => null,
            'graphicID' => null,
        ]);
    }

    protected function dropKnownTables(): void
    {
        foreach ([
            'invTypes',
            'dgmTypeAttributes',
            'invGroups',
            'invCategories',
            'staStations',
            'universe_structures',
            'universe_stations',
            'solar_systems',
            'regions',
            'universe_names',
            'character_ships',
            'character_locations',
            'character_assets',
            'character_skills',
            'character_affiliations',
            'refresh_tokens',
            'character_infos',
            'users',
            'capital_tracker_snapshots',
            'capital_tracker_settings',
            'capital_tracker_entities',
            'capital_tracker_linked_doctrines',
            'capital_tracker_doctrine_fits',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
}
