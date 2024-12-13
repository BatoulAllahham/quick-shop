<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('table_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('address_id')->constrained('addresses');
            $table->foreignId('store_id')->constrained('stores');
            $table->id('driver_id');
            $table->string('total_price');
            $table->float('commission');
            $table->float('driver_charge');
            $table->foreignId('status_id')->constrained('status');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->dateTime('out_to_delivery_date');
            $table->dateTime('arrived_to_delivery_date');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_orders');
    }
};
