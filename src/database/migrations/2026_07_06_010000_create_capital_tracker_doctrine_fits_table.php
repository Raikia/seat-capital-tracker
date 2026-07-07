<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCapitalTrackerDoctrineFitsTable extends Migration
{
    public function up()
    {
        Schema::create('capital_tracker_doctrine_fits', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('ship_type_id');
            $table->string('ship_type_name');
            $table->unsignedInteger('ship_group_id')->nullable();
            $table->string('ship_class', 32);
            $table->longText('eft_text');
            $table->json('parsed_fit');
            $table->timestamps();

            $table->index(['ship_type_id', 'ship_class']);
            $table->index('ship_class');
        });
    }

    public function down()
    {
        Schema::dropIfExists('capital_tracker_doctrine_fits');
    }
}
