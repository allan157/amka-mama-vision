<?php

namespace App\Services\SMS;

use Illuminate\Support\Facades\Log;

class PlaceholderSMSService implements SMSServiceInterface
{
    /**
     * SMS configuration
     */
    protected $config;

    public function __construct()
    {
        $this->config = [
            'sender_id' => config('services.sms.sender_id', 'AMKA-MAMA'),
            'log_messages' => config('services.sms.log_messages', true),
            'demo_mode' => config('services.sms.demo_mode', true),
        ];
    }

    /**
     * Send a single SMS
     */
    public function send(string $phoneNumber, string $message): array
    {
        // Format phone number
        $phoneNumber = $this->formatPhoneNumber($phoneNumber);

        // Log the SMS (for demo purposes)
        if ($this->config['log_messages']) {
            Log::channel('sms')->info('SMS Sent (DEMO MODE)', [
                'to' => $phoneNumber,
                'message' => $message,
                'sender_id' => $this->config['sender_id'],
                'timestamp' => now()->toDateTimeString(),
                'demo_mode' => $this->config['demo_mode'],
            ]);

            // Also log to a dedicated SMS log file
            $this->logToFile($phoneNumber, $message);
        }

        // Simulate successful API response
        return [
            'success' => true,
            'message_id' => 'DEMO-' . uniqid(),
            'phone_number' => $phoneNumber,
            'status' => 'sent',
            'cost' => 0.00,
            'demo_mode' => true,
            'note' => 'This is a demo SMS. No actual message was sent. Enable Africa\'s Talking API for production.'
        ];
    }

    /**
     * Send bulk SMS
     */
    public function sendBulk(array $phoneNumbers, string $message): array
    {
        $results = [];
        
        foreach ($phoneNumbers as $phoneNumber) {
            $results[] = $this->send($phoneNumber, $message);
        }

        return [
            'success' => true,
            'total_sent' => count($results),
            'results' => $results,
            'demo_mode' => true,
        ];
    }

    /**
     * Send personalized messages
     */
    public function sendPersonalized(array $recipients): array
    {
        $results = [];

        foreach ($recipients as $recipient) {
            $phoneNumber = $recipient['phone'] ?? $recipient['phone_number'] ?? null;
            $message = $recipient['message'] ?? '';

            if ($phoneNumber && $message) {
                $results[] = $this->send($phoneNumber, $message);
            }
        }

        return [
            'success' => true,
            'total_sent' => count($results),
            'results' => $results,
            'demo_mode' => true,
        ];
    }

    /**
     * Get SMS balance (demo returns simulated balance)
     */
    public function getBalance(): float
    {
        return 1000.00; // Simulated balance
    }

    /**
     * Get delivery status
     */
    public function getDeliveryStatus(string $messageId): array
    {
        return [
            'message_id' => $messageId,
            'status' => 'Delivered',
            'delivered_at' => now()->subMinutes(rand(1, 5))->toDateTimeString(),
            'demo_mode' => true,
        ];
    }

    /**
     * Format phone number to international format
     */
    protected function formatPhoneNumber(string $phoneNumber): string
    {
        // Remove any non-numeric characters
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);

        // Convert 07XXXXXXXX to 2547XXXXXXXX
        if (strlen($phoneNumber) === 10 && substr($phoneNumber, 0, 1) === '0') {
            $phoneNumber = '254' . substr($phoneNumber, 1);
        }
        
        // Convert 7XXXXXXXX to 2547XXXXXXXX
        if (strlen($phoneNumber) === 9) {
            $phoneNumber = '254' . $phoneNumber;
        }

        return $phoneNumber;
    }

    /**
     * Log SMS to a dedicated file for easy viewing
     */
    protected function logToFile(string $phoneNumber, string $message): void
    {
        $logFile = storage_path('logs/sms-' . date('Y-m-d') . '.log');
        $timestamp = now()->format('Y-m-d H:i:s');
        $logEntry = "[{$timestamp}] DEMO MODE - To: {$phoneNumber} - Message: {$message}\n";
        
        file_put_contents($logFile, $logEntry, FILE_APPEND);
    }
}