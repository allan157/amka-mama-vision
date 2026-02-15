<?php

namespace App\Services\SMS;

interface SMSServiceInterface
{
    /**
     * Send a single SMS
     */
    public function send(string $phoneNumber, string $message): array;

    /**
     * Send bulk SMS to multiple recipients
     */
    public function sendBulk(array $phoneNumbers, string $message): array;

    /**
     * Send personalized messages to multiple recipients
     */
    public function sendPersonalized(array $recipients): array;

    /**
     * Check SMS balance
     */
    public function getBalance(): float;

    /**
     * Get delivery status
     */
    public function getDeliveryStatus(string $messageId): array;
}