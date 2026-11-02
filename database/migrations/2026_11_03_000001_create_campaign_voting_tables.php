<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_campaign_id')->constrained('group_campaigns')->cascadeOnDelete();
            $table->foreignId('design_id')->constrained('designs')->cascadeOnDelete();
            $table->integer('score')->default(0); // Borda count: Rank 1 = 3, Rank 2 = 2, Rank 1 = 1
            $table->integer('vote_count')->default(0);
            $table->timestamps();

            $table->unique(['group_campaign_id', 'design_id']);
        });

        Schema::create('campaign_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_campaign_id')->constrained('group_campaigns')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('rank_1_design_id')->constrained('designs')->cascadeOnDelete();
            $table->foreignId('rank_2_design_id')->nullable()->constrained('designs')->nullOnDelete();
            $table->foreignId('rank_3_design_id')->nullable()->constrained('designs')->nullOnDelete();
            $table->text('feedback')->nullable();
            $table->timestamps();

            $table->unique(['group_campaign_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_votes');
        Schema::dropIfExists('campaign_candidates');
    }
};

