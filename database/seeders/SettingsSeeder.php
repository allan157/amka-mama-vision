<?php
// database/seeders/SettingsSeeder.php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        // Organization Settings
        $this->createSettings('organization', [
            [
                'key' => 'organization_name',
                'value' => 'Amka Mama Vision',
                'type' => 'text',
                'description' => 'Organization name displayed throughout the system',
                'sort_order' => 1
            ],
            [
                'key' => 'organization_slogan',
                'value' => 'Empowering Women, Transforming Communities',
                'type' => 'text',
                'description' => 'Organization slogan or tagline',
                'sort_order' => 2
            ],
            [
                'key' => 'organization_logo',
                'value' => null,
                'type' => 'file',
                'description' => 'Organization logo (recommended size: 200x50px)',
                'sort_order' => 3
            ],
            [
                'key' => 'organization_phone',
                'value' => '+254 700 000000',
                'type' => 'text',
                'description' => 'Primary contact phone number',
                'sort_order' => 4
            ],
            [
                'key' => 'organization_email',
                'value' => 'info@amkamamavision.org',
                'type' => 'email',
                'description' => 'Primary contact email address',
                'sort_order' => 5
            ],
            [
                'key' => 'organization_address',
                'value' => '123 Mama Street, Nairobi, Kenya',
                'type' => 'textarea',
                'description' => 'Physical address',
                'sort_order' => 6
            ],
            [
                'key' => 'organization_website',
                'value' => 'https://amkamamavision.org',
                'type' => 'url',
                'description' => 'Organization website URL',
                'sort_order' => 7
            ],
            [
                'key' => 'facebook_url',
                'value' => null,
                'type' => 'url',
                'description' => 'Facebook page URL',
                'sort_order' => 8
            ],
            [
                'key' => 'twitter_url',
                'value' => null,
                'type' => 'url',
                'description' => 'Twitter/X profile URL',
                'sort_order' => 9
            ],
            [
                'key' => 'instagram_url',
                'value' => null,
                'type' => 'url',
                'description' => 'Instagram profile URL',
                'sort_order' => 10
            ],
            [
                'key' => 'date_format',
                'value' => 'd/m/Y',
                'type' => 'select',
                'options' => json_encode([
                    'd/m/Y' => 'DD/MM/YYYY',
                    'm/d/Y' => 'MM/DD/YYYY',
                    'Y-m-d' => 'YYYY-MM-DD',
                    'd M Y' => 'DD Mon YYYY',
                    'M d, Y' => 'Mon DD, YYYY'
                ]),
                'description' => 'Date display format',
                'sort_order' => 11
            ],
            [
                'key' => 'time_format',
                'value' => 'H:i',
                'type' => 'select',
                'options' => json_encode([
                    'H:i' => '24 Hour (14:30)',
                    'h:i A' => '12 Hour (02:30 PM)',
                    'h:i a' => '12 Hour (02:30 pm)'
                ]),
                'description' => 'Time display format',
                'sort_order' => 12
            ],
            [
                'key' => 'timezone',
                'value' => 'Africa/Nairobi',
                'type' => 'select',
                'options' => json_encode([
                    'Africa/Nairobi' => 'Nairobi (EAT)',
                    'Africa/Lagos' => 'Lagos (WAT)',
                    'Africa/Cairo' => 'Cairo (EET)',
                    'Africa/Johannesburg' => 'Johannesburg (SAST)',
                    'Africa/Casablanca' => 'Casablanca (WET)'
                ]),
                'description' => 'System timezone',
                'sort_order' => 13
            ],
        ]);

        // Payment Settings
        $this->createSettings('payment', [
            [
                'key' => 'mpesa_paybill',
                'value' => '12345',
                'type' => 'text',
                'description' => 'MPESA Paybill/Till number',
                'sort_order' => 1
            ],
            [
                'key' => 'mpesa_account',
                'value' => 'AMKA-MAMA',
                'type' => 'text',
                'description' => 'MPESA Account number (usually your organization code)',
                'sort_order' => 2
            ],
            [
                'key' => 'registration_fee',
                'value' => '500',
                'type' => 'number',
                'description' => 'One-time registration fee amount',
                'sort_order' => 3
            ],
            [
                'key' => 'monthly_contribution',
                'value' => '200',
                'type' => 'number',
                'description' => 'Monthly membership contribution amount',
                'sort_order' => 4
            ],
            [
                'key' => 'payment_verification_method',
                'value' => 'manual',
                'type' => 'select',
                'options' => json_encode([
                    'manual' => 'Manual Verification',
                    'auto' => 'Automatic Verification',
                    'hybrid' => 'Hybrid (Manual + Auto)'
                ]),
                'description' => 'How payments should be verified',
                'sort_order' => 5
            ],
            [
                'key' => 'receipt_prefix',
                'value' => 'AMV',
                'type' => 'text',
                'description' => 'Prefix for receipt numbers',
                'sort_order' => 6
            ],
            [
                'key' => 'receipt_number_format',
                'value' => '{PREFIX}-{YEAR}-{SEQUENCE:6}',
                'type' => 'text',
                'description' => 'Format: {PREFIX}, {YEAR}, {MONTH}, {DAY}, {SEQUENCE:n}',
                'sort_order' => 7
            ],
            [
                'key' => 'mpesa_api_environment',
                'value' => 'sandbox',
                'type' => 'select',
                'options' => json_encode([
                    'sandbox' => 'Sandbox (Testing)',
                    'production' => 'Production (Live)'
                ]),
                'description' => 'MPESA API environment',
                'sort_order' => 8
            ],
            [
                'key' => 'mpesa_consumer_key',
                'value' => null,
                'type' => 'text',
                'is_encrypted' => true,
                'description' => 'MPESA API Consumer Key',
                'sort_order' => 9
            ],
            [
                'key' => 'mpesa_consumer_secret',
                'value' => null,
                'type' => 'text',
                'is_encrypted' => true,
                'description' => 'MPESA API Consumer Secret',
                'sort_order' => 10
            ],
            [
                'key' => 'mpesa_passkey',
                'value' => null,
                'type' => 'text',
                'is_encrypted' => true,
                'description' => 'MPESA API Passkey',
                'sort_order' => 11
            ],
            [
                'key' => 'mpesa_shortcode',
                'value' => null,
                'type' => 'text',
                'description' => 'MPESA Shortcode (Business number)',
                'sort_order' => 12
            ],
        ]);

        // SMS Settings
        $this->createSettings('sms', [
            [
                'key' => 'sms_provider',
                'value' => 'africastalking',
                'type' => 'select',
                'options' => json_encode([
                    'africastalking' => 'Africa\'s Talking',
                    'twilio' => 'Twilio',
                    'log' => 'Log Only (Testing)'
                ]),
                'description' => 'SMS service provider',
                'sort_order' => 1
            ],
            [
                'key' => 'sms_demo_mode',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Enable demo mode (logs SMS, no actual sending)',
                'sort_order' => 2
            ],
            [
                'key' => 'africastalking_username',
                'value' => null,
                'type' => 'text',
                'is_encrypted' => true,
                'description' => 'Africa\'s Talking API username',
                'sort_order' => 3
            ],
            [
                'key' => 'africastalking_api_key',
                'value' => null,
                'type' => 'text',
                'is_encrypted' => true,
                'description' => 'Africa\'s Talking API key',
                'sort_order' => 4
            ],
            [
                'key' => 'sms_sender_id',
                'value' => 'AMKA-MAMA',
                'type' => 'text',
                'description' => 'SMS Sender ID (max 11 characters)',
                'sort_order' => 5
            ],
            [
                'key' => 'sms_approval_template',
                'value' => 'Dear {name}, your membership application has been APPROVED. Your membership number is {member_number}. Welcome to Amka Mama Vision!',
                'type' => 'textarea',
                'description' => 'SMS template for application approval',
                'sort_order' => 6
            ],
            [
                'key' => 'sms_rejection_template',
                'value' => 'Dear {name}, thank you for your interest in Amka Mama Vision. Unfortunately, your membership application has been rejected. Reason: {reason}',
                'type' => 'textarea',
                'description' => 'SMS template for application rejection',
                'sort_order' => 7
            ],
            [
                'key' => 'sms_birthday_template',
                'value' => 'Dear {name}, Amka Mama Vision wishes you a very happy birthday! We celebrate you today. 🎉',
                'type' => 'textarea',
                'description' => 'SMS template for birthday wishes',
                'sort_order' => 8
            ],
            [
                'key' => 'sms_reminder_template',
                'value' => 'Reminder: {event_name} is tomorrow at {event_time}. Venue: {event_venue}. We look forward to seeing you!',
                'type' => 'textarea',
                'description' => 'SMS template for event reminders',
                'sort_order' => 9
            ],
            [
                'key' => 'sms_contribution_reminder_template',
                'value' => 'Dear {name}, your monthly contribution of KES {amount} is due on {due_date}. Pay via MPESA Paybill {paybill}, Account {account}.',
                'type' => 'textarea',
                'description' => 'SMS template for contribution reminders',
                'sort_order' => 10
            ],
        ]);

        // Email Settings
        $this->createSettings('email', [
            [
                'key' => 'mail_driver',
                'value' => 'smtp',
                'type' => 'select',
                'options' => json_encode([
                    'smtp' => 'SMTP',
                    'mailgun' => 'Mailgun',
                    'ses' => 'Amazon SES',
                    'sendmail' => 'Sendmail',
                    'log' => 'Log (Testing)'
                ]),
                'description' => 'Email driver',
                'sort_order' => 1
            ],
            [
                'key' => 'mail_host',
                'value' => null,
                'type' => 'text',
                'description' => 'SMTP host',
                'sort_order' => 2
            ],
            [
                'key' => 'mail_port',
                'value' => '587',
                'type' => 'number',
                'description' => 'SMTP port',
                'sort_order' => 3
            ],
            [
                'key' => 'mail_username',
                'value' => null,
                'type' => 'text',
                'is_encrypted' => true,
                'description' => 'SMTP username',
                'sort_order' => 4
            ],
            [
                'key' => 'mail_password',
                'value' => null,
                'type' => 'text',
                'is_encrypted' => true,
                'description' => 'SMTP password',
                'sort_order' => 5
            ],
            [
                'key' => 'mail_encryption',
                'value' => 'tls',
                'type' => 'select',
                'options' => json_encode([
                    'tls' => 'TLS',
                    'ssl' => 'SSL',
                    'null' => 'None'
                ]),
                'description' => 'SMTP encryption',
                'sort_order' => 6
            ],
            [
                'key' => 'mail_from_address',
                'value' => null,
                'type' => 'email',
                'description' => 'Default from email address',
                'sort_order' => 7
            ],
            [
                'key' => 'mail_from_name',
                'value' => null,
                'type' => 'text',
                'description' => 'Default from name',
                'sort_order' => 8
            ],
            [
                'key' => 'mailgun_domain',
                'value' => null,
                'type' => 'text',
                'description' => 'Mailgun domain',
                'sort_order' => 9
            ],
            [
                'key' => 'mailgun_secret',
                'value' => null,
                'type' => 'text',
                'is_encrypted' => true,
                'description' => 'Mailgun secret',
                'sort_order' => 10
            ],
        ]);

        // System Settings
        $this->createSettings('system', [
            [
                'key' => 'maintenance_mode',
                'value' => false,
                'type' => 'boolean',
                'description' => 'Enable maintenance mode (only admins can access)',
                'sort_order' => 1
            ],
            [
                'key' => 'debug_mode',
                'value' => false,
                'type' => 'boolean',
                'description' => 'Enable debug mode (shows detailed error messages)',
                'sort_order' => 2
            ],
            [
                'key' => 'items_per_page',
                'value' => '20',
                'type' => 'number',
                'description' => 'Default items per page for listings',
                'sort_order' => 3
            ],
            [
                'key' => 'enable_registration',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Allow new member registrations',
                'sort_order' => 4
            ],
            [
                'key' => 'auto_approve_members',
                'value' => false,
                'type' => 'boolean',
                'description' => 'Automatically approve new member registrations',
                'sort_order' => 5
            ],
            [
                'key' => 'enable_birthday_sms',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Automatically send birthday wishes',
                'sort_order' => 6
            ],
            [
                'key' => 'enable_meeting_reminders',
                'value' => true,
                'type' => 'boolean',
                'description' => 'Automatically send meeting reminders',
                'sort_order' => 7
            ],
            [
                'key' => 'backup_retention_days',
                'value' => '30',
                'type' => 'number',
                'description' => 'Number of days to keep database backups',
                'sort_order' => 8
            ],
            [
                'key' => 'auto_backup_enabled',
                'value' => false,
                'type' => 'boolean',
                'description' => 'Enable automatic database backups',
                'sort_order' => 9
            ],
            [
                'key' => 'auto_backup_frequency',
                'value' => 'daily',
                'type' => 'select',
                'options' => json_encode([
                    'hourly' => 'Hourly',
                    'daily' => 'Daily',
                    'weekly' => 'Weekly',
                    'monthly' => 'Monthly'
                ]),
                'description' => 'Automatic backup frequency',
                'sort_order' => 10
            ],
            [
                'key' => 'session_lifetime',
                'value' => '120',
                'type' => 'number',
                'description' => 'Session lifetime in minutes',
                'sort_order' => 11
            ],
        ]);
    }

    private function createSettings($group, $settings)
    {
        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                array_merge($setting, ['group' => $group])
            );
        }
    }
}