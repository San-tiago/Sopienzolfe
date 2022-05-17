<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceiverDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receiver_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('order_number');
            $table->string('fromemail');
            $table->string('receivername');
            $table->string('payment_type');
            $table->string('receiveraddress');
            $table->string('province');
            $table->string('municipality/city');
            $table->string('receivercontactnumber');
            $table->string('transac_status')->default('0');
            $table->string('note')->default('')->nullable();
            $table->string('delivery_date')->default('');
            $table->string('start_order_process')->nullable()->default('');
            $table->string('end_order_process')->nullable()->default('');
            $table->string('delivery_platform')->default('');
            $table->string('date_delivered')->default('');
          
            $table->string('time_delivered')->default('');
            $table->string('rider_name')->default('');
            $table->string('rider_contactnumber')->default('');
            $table->string('proof')->nullable()->default('');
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
        Schema::dropIfExists('receiver_details');
    }
}
