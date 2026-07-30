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
            // $table->string('image')->nullable(); // cover image filename only, not full URL
            // $table->boolean('featured')->default(false);
            $table->boolean('has_variants')->default(false);
            $table->timestamps();
            $table->string('sku')->unique()->nullable();

            // $table->index(['available', 'featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
