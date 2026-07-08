<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLinkedDoctrineSources extends Migration
{
    public function up()
    {
        Schema::create('capital_tracker_linked_doctrines', function (Blueprint $table) {
            $table->id();
            $table->string('source_type', 64);
            $table->unsignedBigInteger('source_doctrine_id');
            $table->string('source_doctrine_name');
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();

            $table->unique(['source_type', 'source_doctrine_id'], 'ct_linked_doctrine_source_unique');
        });

        Schema::table('capital_tracker_doctrine_fits', function (Blueprint $table) {
            $table->string('source_type', 64)->nullable()->after('parsed_fit');
            $table->unsignedBigInteger('source_doctrine_id')->nullable()->after('source_type');
            $table->string('source_doctrine_name')->nullable()->after('source_doctrine_id');
            $table->unsignedBigInteger('source_fitting_id')->nullable()->after('source_doctrine_name');
            $table->timestamp('source_synced_at')->nullable()->after('source_fitting_id');

            $table->unique(['source_type', 'source_doctrine_id', 'source_fitting_id'], 'ct_doctrine_fit_source_unique');
            $table->index(['source_type', 'source_doctrine_id'], 'ct_doctrine_fit_source_index');
        });
    }

    public function down()
    {
        Schema::table('capital_tracker_doctrine_fits', function (Blueprint $table) {
            $table->dropUnique('ct_doctrine_fit_source_unique');
            $table->dropIndex('ct_doctrine_fit_source_index');
            $table->dropColumn([
                'source_type',
                'source_doctrine_id',
                'source_doctrine_name',
                'source_fitting_id',
                'source_synced_at',
            ]);
        });

        Schema::dropIfExists('capital_tracker_linked_doctrines');
    }
}
