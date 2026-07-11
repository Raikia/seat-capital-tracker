<?php

namespace Raikia\SeatCapitalTracker\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

trait CreatesDatabaseSchema
{
    protected function createDatabaseSchema(): void
    {
        $this->dropKnownTables();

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
            'invGroups',
            'invCategories',
            'capital_tracker_settings',
            'capital_tracker_linked_doctrines',
            'capital_tracker_doctrine_fits',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
}
