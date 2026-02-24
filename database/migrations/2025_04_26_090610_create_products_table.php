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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->longText('description')->nullable();
            $table->string('short_description')->nullable();
            $table->decimal('price', 8, 2);
            $table->enum('catalog', ['free', 'paid'])->default('free');
            $table->string('download_url')->nullable();
            $table->integer('download_count')->default(0)->nullable();
            $table->string('image')->nullable();
            $table->string('slug')->unique();
            $table->string('video_url')->nullable();
            $table->string('product_reff')->nullable();
            $table->decimal('likes', 10,0)->default(0);
            $table->decimal('sales', 10,0)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
