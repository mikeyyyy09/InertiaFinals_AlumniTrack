<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('student_id', 50)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 255)->unique();
            $table->string('phone', 20)->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('graduation_year', 4);
            $table->string('degree_program', 100);
            $table->string('current_company', 150)->nullable();
            $table->string('job_title', 100)->nullable();
            $table->text('bio')->nullable();
            $table->string('linkedin_url', 255)->nullable();
            $table->string('location', 150)->nullable();
            $table->enum('employment_status', ['employed', 'self_employed', 'unemployed', 'studying', 'other'])->default('employed');
            $table->boolean('is_public')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
            
            $table->index(['graduation_year', 'degree_program']);
            $table->index('employment_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni');
    }
};
