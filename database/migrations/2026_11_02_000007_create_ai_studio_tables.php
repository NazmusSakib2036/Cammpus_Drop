<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_credits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('balance')->default(25);
            $table->integer('total_used')->default(0);
            $table->string('tier')->default('standard'); // free, student, pro, club
            $table->timestamps();
        });

        Schema::create('ai_generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('prompt');
            $table->text('enhanced_prompt')->nullable();
            $table->string('category')->default('hoodie');
            $table->string('style')->default('Cyberpunk / Futuristic');
            $table->string('primary_color')->nullable();
            $table->string('secondary_color')->nullable();
            $table->string('complexity')->default('Medium');
            $table->string('theme')->nullable();
            $table->json('generated_images')->nullable();
            $table->integer('selected_index')->nullable();
            $table->integer('credits_consumed')->default(1);
            $table->string('provider')->default('openai'); // openai, mock, stability
            $table->string('status')->default('completed'); // pending, completed, failed
            $table->text('error_message')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_generation_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ai_generation_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action'); // generate_image, refine_prompt, remove_bg, suggest_slogan
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('customizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('design_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title')->default('My Custom Merch');
            $table->json('config_json'); // garment color, decals front/back, text, scale, pos
            $table->string('preview_front')->nullable();
            $table->string('preview_back')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customizations');
        Schema::dropIfExists('ai_generation_logs');
        Schema::dropIfExists('ai_generations');
        Schema::dropIfExists('ai_credits');
    }
};

