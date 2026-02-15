<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Add approved_at if it doesn't exist
            if (!Schema::hasColumn('members', 'approved_at')) {
                $table->timestamp('approved_at')->nullable();
            }
            
            // Add rejection columns if they don't exist
            if (!Schema::hasColumn('members', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }
            
            if (!Schema::hasColumn('members', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable();
            }
            
            if (!Schema::hasColumn('members', 'rejected_by')) {
                $table->foreignId('rejected_by')->nullable()->constrained('users');
            }
            
            // Add suspension columns if they don't exist
            if (!Schema::hasColumn('members', 'suspension_reason')) {
                $table->text('suspension_reason')->nullable();
            }
            
            if (!Schema::hasColumn('members', 'suspended_at')) {
                $table->timestamp('suspended_at')->nullable();
            }
            
            if (!Schema::hasColumn('members', 'suspended_by')) {
                $table->foreignId('suspended_by')->nullable()->constrained('users');
            }
            
            if (!Schema::hasColumn('members', 'suspension_end_at')) {
                $table->timestamp('suspension_end_at')->nullable();
            }
            
            // Add activation columns if they don't exist
            if (!Schema::hasColumn('members', 'activated_at')) {
                $table->timestamp('activated_at')->nullable();
            }
            
            if (!Schema::hasColumn('members', 'activated_by')) {
                $table->foreignId('activated_by')->nullable()->constrained('users');
            }
            
            // Add last activity column
            if (!Schema::hasColumn('members', 'last_activity_at')) {
                $table->timestamp('last_activity_at')->nullable();
            }
            
            // Add verification token - place it after a column that definitely exists
            if (!Schema::hasColumn('members', 'verification_token')) {
                $table->string('verification_token', 64)->nullable()->index();
            }
            
            if (!Schema::hasColumn('members', 'verification_token_expires_at')) {
                $table->timestamp('verification_token_expires_at')->nullable();
            }
            
            // Add ID card fields
            if (!Schema::hasColumn('members', 'id_card_number')) {
                $table->string('id_card_number', 50)->nullable()->unique();
            }
            
            if (!Schema::hasColumn('members', 'id_card_issued_at')) {
                $table->timestamp('id_card_issued_at')->nullable();
            }
            
            if (!Schema::hasColumn('members', 'id_card_expires_at')) {
                $table->timestamp('id_card_expires_at')->nullable();
            }
            
            // Add emergency contact fields
            if (!Schema::hasColumn('members', 'emergency_contact_name')) {
                $table->string('emergency_contact_name', 255)->nullable();
            }
            
            if (!Schema::hasColumn('members', 'emergency_contact_phone')) {
                $table->string('emergency_contact_phone', 20)->nullable();
            }
            
            if (!Schema::hasColumn('members', 'emergency_contact_relationship')) {
                $table->string('emergency_contact_relationship', 100)->nullable();
            }
            
            // Add membership fee fields
            if (!Schema::hasColumn('members', 'membership_fee')) {
                $table->decimal('membership_fee', 10, 2)->default(0);
            }
            
            if (!Schema::hasColumn('members', 'payment_frequency')) {
                $table->string('payment_frequency', 50)->default('monthly');
            }
            
            if (!Schema::hasColumn('members', 'next_payment_due')) {
                $table->timestamp('next_payment_due')->nullable();
            }
            
            if (!Schema::hasColumn('members', 'last_payment_date')) {
                $table->timestamp('last_payment_date')->nullable();
            }
            
            if (!Schema::hasColumn('members', 'payment_reminder_sent_at')) {
                $table->timestamp('payment_reminder_sent_at')->nullable();
            }
            
            // Add notes and tags
            if (!Schema::hasColumn('members', 'notes')) {
                $table->text('notes')->nullable();
            }
            
            if (!Schema::hasColumn('members', 'tags')) {
                $table->json('tags')->nullable();
            }
            
            if (!Schema::hasColumn('members', 'custom_fields')) {
                $table->json('custom_fields')->nullable();
            }
            
            // Add source fields
            if (!Schema::hasColumn('members', 'source')) {
                $table->string('source', 50)->default('registration');
            }
            
            if (!Schema::hasColumn('members', 'source_details')) {
                $table->json('source_details')->nullable();
            }
        });

        // Add indexes after all columns are added
        Schema::table('members', function (Blueprint $table) {
            // Status and approval index
            if (Schema::hasColumn('members', 'status') && Schema::hasColumn('members', 'approved_at')) {
                $table->index(['status', 'approved_at'], 'members_status_approved_idx');
            }
            
            // Membership type and payment due index
            if (Schema::hasColumn('members', 'membership_type') && Schema::hasColumn('members', 'next_payment_due')) {
                $table->index(['membership_type', 'next_payment_due'], 'members_type_payment_due_idx');
            }
            
            // ID card number index
            if (Schema::hasColumn('members', 'id_card_number')) {
                $table->index('id_card_number', 'members_id_card_idx');
            }
            
            // Verification token index
            if (Schema::hasColumn('members', 'verification_token')) {
                $table->index('verification_token', 'members_verification_token_idx');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $columns = [
                'approved_at',
                'rejection_reason',
                'rejected_at',
                'rejected_by',
                'suspension_reason',
                'suspended_at',
                'suspended_by',
                'suspension_end_at',
                'activated_at',
                'activated_by',
                'last_activity_at',
                'verification_token',
                'verification_token_expires_at',
                'id_card_number',
                'id_card_issued_at',
                'id_card_expires_at',
                'emergency_contact_name',
                'emergency_contact_phone',
                'emergency_contact_relationship',
                'membership_fee',
                'payment_frequency',
                'next_payment_due',
                'last_payment_date',
                'payment_reminder_sent_at',
                'notes',
                'tags',
                'custom_fields',
                'source',
                'source_details'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('members', $column)) {
                    $table->dropColumn($column);
                }
            }

            // Drop indexes
            $indexes = [
                'members_status_approved_idx',
                'members_type_payment_due_idx',
                'members_id_card_idx',
                'members_verification_token_idx'
            ];

            foreach ($indexes as $index) {
                if ($this->indexExists('members', $index)) {
                    $table->dropIndex($index);
                }
            }

            // Drop unique constraint for id_card_number
            if (Schema::hasColumn('members', 'id_card_number')) {
                $table->dropUnique('members_id_card_number_unique');
            }
        });
    }

    /**
     * Check if an index exists on a table.
     */
    private function indexExists($table, $index)
    {
        $schema = Schema::getConnection()->getDoctrineSchemaManager();
        $indexes = $schema->listTableIndexes($table);
        return array_key_exists($index, $indexes);
    }
};