<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->text('description');
            $table->enum('type', ['reunion', 'networking', 'workshop', 'seminar', 'fundraiser', 'career_fair', 'social']);
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->string('location', 255);
            $table->string('virtual_link', 255)->nullable();
            $table->boolean('is_virtual')->default(false);
            $table->integer('max_attendees')->nullable();
            $table->decimal('registration_fee', 8, 2)->default(0.00);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
            
            $table->index(['start_date', 'is_active']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
