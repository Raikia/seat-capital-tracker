<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCapitalTrackerSnapshotsTable extends Migration
{
    public function up()
    {
        Schema::create('capital_tracker_snapshots', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->longText('payload')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('capital_tracker_snapshots');
    }
}
