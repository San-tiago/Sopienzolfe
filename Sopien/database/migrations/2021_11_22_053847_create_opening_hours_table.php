<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOpeningHoursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('opening_hours', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('oh_mon_start');
            $table->string('oh_mon_end');
            $table->string('oh_tue_start');
            $table->string('oh_tue_end');
            $table->string('oh_wed_start');
            $table->string('oh_wed_end');
            $table->string('oh_thur_start');
            $table->string('oh_thur_end');
            $table->string('oh_fri_start');
            $table->string('oh_fri_end');
            $table->string('oh_sat_start');
            $table->string('oh_sat_end');
            $table->string('oh_sun_start');
            $table->string('oh_sun_end');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('opening_hours');
    }
}
