<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('icon')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('base_price', 10, 2);
            $table->string('default_model_type')->default('tshirt'); // tshirt, hoodie, cap, tote, jersey, sweatshirt
            $table->boolean('is_customizable')->default(true);
            $table->integer('min_bulk_quantity')->default(10);
            $table->string('featured_image')->nullable();
            $table->json('gallery_images')->nullable();
            $table->json('specifications')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('size'); // S, M, L, XL, XXL, FREE
            $table->string('color_name'); // Jet Black, Cloud White, Royal Blue, Forest Green
            $table->string('color_hex', 10)->default('#000000');
            $table->integer('stock_quantity')->default(100);
            $table->decimal('additional_price', 10, 2)->default(0.00);
            $table->string('sku')->nullable();
            $table->timestamps();
        });

        Schema::create('product_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // e.g. 100% Combed Cotton, French Terry Cotton, DryFit Mesh
            $table->text('description')->nullable();
            $table->integer('gsm')->nullable(); // 180, 220, 320 GSM
            $table->boolean('eco_certified')->default(false);
            $table->decimal('additional_cost', 10, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_materials');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};

