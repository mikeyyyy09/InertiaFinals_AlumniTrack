<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('engagements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('alumni_id');
            $table->enum('type', ['event_attendance', 'donation', 'mentorship', 'survey_response', 'newsletter_open', 'job_referral', 'networking']);
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->date('engagement_date');
            $table->decimal('value', 10, 2)->nullable();
            $table->string('status', 50)->default('completed');
            $table->json('metadata')->nullable();
            $table->timestamps();
            
            $table->index(['alumni_id', 'type']);
            $table->index('engagement_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('engagements');
    }
};
