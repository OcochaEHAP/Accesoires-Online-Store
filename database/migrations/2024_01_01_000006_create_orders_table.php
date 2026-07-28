<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Guest customer info (no accounts, so this is captured inline per order)
            $table->string('customer_name');
            $table->string('phone');
            $table->string('city');
            $table->string('address');
            $table->text('notes')->nullable();

            $table->decimal('subtotal', 10, 2);
            $table->decimal('shipping', 10, 2)->default(0);
            $table->decimal('total', 10, 2);

            $table->enum('status', [
                'pending',
                'confirmed',
                'out_for_delivery',
                'delivered',
                'cancelled',
            ])->default('pending');

            $table->timestamps();

            $table->index('status');
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
