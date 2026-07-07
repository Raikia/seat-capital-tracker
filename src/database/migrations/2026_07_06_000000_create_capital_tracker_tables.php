<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCapitalTrackerTables extends Migration
{
    public function up()
    {
        Schema::create('capital_tracker_entities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('entity_id');
            $table->string('entity_type', 32);
            $table->string('name')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['entity_id', 'entity_type']);
            $table->index('entity_type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('capital_tracker_entities');
    }
}
