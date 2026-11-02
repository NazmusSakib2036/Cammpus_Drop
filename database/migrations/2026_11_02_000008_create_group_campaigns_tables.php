<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('group_campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('creator_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('design_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('target_quantity')->default(50);
            $table->integer('current_quantity')->default(0);
            $table->integer('min_order_qty')->default(20);
            $table->decimal('base_price', 10, 2);
            $table->integer('tier_1_qty')->default(10);
            $table->decimal('tier_1_price', 10, 2);
            $table->integer('tier_2_qty')->default(30);
            $table->decimal('tier_2_price', 10, 2);
            $table->integer('tier_3_qty')->default(50);
            $table->decimal('tier_3_price', 10, 2);
            $table->dateTime('deadline');
            $table->string('status')->default('active'); // active, target_reached, in_production, completed, cancelled
            $table->string('cover_image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('group_campaign_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('size')->default('L');
            $table->string('color')->default('Jet Black');
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_amount', 10, 2);
            $table->string('payment_status')->default('paid'); // pending, paid, refunded
            $table->string('trx_id')->nullable();
            $table->string('payment_method')->default('bkash');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_campaign_members');
        Schema::dropIfExists('group_campaigns');
    }
};

