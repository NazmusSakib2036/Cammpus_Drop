<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('company_name');
            $table->string('slug')->unique();
            $table->string('registration_no')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('city')->default('Dhaka');
            $table->text('address')->nullable();
            $table->integer('min_order_qty')->default(20);
            $table->integer('avg_lead_days')->default(7);
            $table->integer('capacity_per_week')->default(1000);
            $table->decimal('rating', 3, 2)->default(5.00);
            $table->boolean('is_verified')->default(false);
            $table->text('bio')->nullable();
            $table->json('certifications')->nullable();
            $table->timestamps();
        });

        Schema::create('supplier_portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image_url');
            $table->string('category')->default('Apparel');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_portfolios');
        Schema::dropIfExists('suppliers');
    }
};

