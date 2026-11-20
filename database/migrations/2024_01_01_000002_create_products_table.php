<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->decimal('cost_price', 10, 2);
            $table->decimal('sell_price', 10, 2)->nullable();
            // $table->string('image')->nullable(); // cover image filename only, not full URL
            // $table->boolean('featured')->default(false);
            $table->boolean('has_options')->default(false);
            $table->timestamps();
            $table->string('sku')->unique()->nullable();
            $table->boolean('available')->default(true);


            // $table->index(['available', 'featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
