<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('event_categories');
            $table->enum('activity_type', ['meeting', 'training', 'workshop', 'event', 'fundraiser', 'social', 'other'])->default('event');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('venue');
            $table->text('address')->nullable();
            $table->string('location_link')->nullable();
            $table->integer('max_participants')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->json('participants')->nullable();
            $table->json('waiting_list')->nullable();
            $table->json('attendance')->nullable();
            $table->json('materials')->nullable();
            $table->json('speakers')->nullable();
            $table->json('sponsors')->nullable();
            $table->enum('status', ['draft', 'published', 'cancelled', 'completed'])->default('draft');
            $table->boolean('requires_rsvp')->default(true);
            $table->boolean('allow_waiting_list')->default(true);
            $table->date('registration_deadline')->nullable();
            $table->time('registration_cutoff_time')->nullable();
            $table->foreignId('organized_by')->constrained('users');
            $table->string('contact_person')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->text('notes')->nullable();
            $table->string('featured_image')->nullable();
            $table->json('gallery')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['date', 'status']);
            $table->index('activity_type');
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};