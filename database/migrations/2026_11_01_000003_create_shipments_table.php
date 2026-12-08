<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_no')->unique();
            $table->string('customer');
            $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('courier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('carrier_id')->constrained('carriers')->restrictOnDelete();
            $table->string('origin');
            $table->string('destination');
            $table->double('origin_lat')->nullable();
            $table->double('origin_lng')->nullable();
            $table->double('dest_lat')->nullable();
            $table->double('dest_lng')->nullable();
            $table->string('transport_mode')->default('land')->index(); // air | sea | land
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('items_total', 12, 2)->default(0);
            $table->decimal('weight_kg', 10, 2)->default(0);
            $table->string('description')->nullable();
            $table->date('shipped_at')->nullable();
            $table->date('eta')->nullable();
            $table->date('delivered_at')->nullable();
            $table->string('status')->default('pending')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
