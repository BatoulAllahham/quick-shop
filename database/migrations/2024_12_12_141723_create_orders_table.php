<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('address_id')->constrained('addresses');
            $table->foreignId('store_id')->constrained('stores');
            $table->foreignId('status_id')->constrained('statuses');
            $table->foreignId('driver_id')->nullable()->constrained('drivers');
            $table->float('total_price');
            $table->float('commission');
            $table->float('driver_charge')->nullable();
            $table->dateTime('being_prepared_date')->nullable();
            $table->dateTime('ready_date')->nullable();
            $table->dateTime('out_to_delivery_date')->nullable();
            $table->dateTime('being_delivered')->nullable();
            $table->dateTime('delivered_date')->nullable();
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
