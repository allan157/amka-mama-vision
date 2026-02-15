<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('membership_number')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_name')->nullable();
            $table->string('national_id')->unique();
            $table->date('date_of_birth');
            $table->string('phone_number')->unique();
            $table->string('email')->nullable();
            $table->string('county');
            $table->string('sub_county');
            $table->string('ward');
            $table->string('village');
            $table->string('occupation');
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed']);
            $table->integer('number_of_children')->default(0);
            $table->string('next_of_kin_name');
            $table->string('next_of_kin_phone');
            $table->string('next_of_kin_relationship');
            $table->string('education_level');
            $table->string('disability_status')->default('none');
            $table->text('special_skills')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('id_card_path')->nullable();
            $table->decimal('registration_fee', 10, 2)->default(500.00);
            $table->string('mpesa_transaction_code')->nullable();
            $table->enum('status', ['pending', 'active', 'suspended', 'inactive'])->default('pending');
            $table->enum('membership_type', ['regular', 'associate', 'honorary'])->default('regular');
            $table->date('registration_date');
            $table->date('approval_date')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};