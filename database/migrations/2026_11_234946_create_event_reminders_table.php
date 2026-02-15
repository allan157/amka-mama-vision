<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['email', 'sms'])->default('sms');
            $table->enum('schedule', ['1_day_before', '2_hours_before', '30_min_before', 'custom'])->default('1_day_before');
            $table->integer('custom_minutes')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->boolean('is_sent')->default(false);
            $table->timestamp('scheduled_at');
            $table->timestamp('sent_at')->nullable();
            $table->json('recipients')->nullable();
            $table->json('response')->nullable();
            $table->timestamps();
            
            $table->index(['activity_id', 'is_sent', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_reminders');
    }
};