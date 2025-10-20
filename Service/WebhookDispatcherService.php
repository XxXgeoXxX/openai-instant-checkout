<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Service;

use Magento\Framework\HTTP\Client\Curl;
use Magento\Framework\Serialize\SerializerInterface;
use Angeo\OpenAiInstantCheckout\Model\Config\Webhooks\WebhooksConfig;

class WebhookDispatcherService
{
    public function __construct(
        private readonly Curl $curl,
        private readonly SerializerInterface $serializer,
        private readonly WebhooksConfig $webhooksConfig
    ) {}

    public function execute(string $status, string $sessionId): void
    {
        if (!$this->webhooksConfig->isEnabled()) {
            return;
        }

        $payload = $this->serializer->serialize($this->getOrderPayload($status, $sessionId));
        $signature = $this->generateSignature($payload);

        try {
            $signatureKey = implode('_', [
                $this->webhooksConfig->getWebhookMerchantName(),
                'Signature'
            ]);

            $this->curl->setHeaders([
                'Content-Type' => 'application/json',
                $signatureKey => $signature,
                'Timestamp', (string) date('c')
            ]);

            $this->curl->post($this->webhooksConfig->getWebhookUrl(), $payload);
        } catch (\Exception) {}
    }

    private function generateSignature(string $payload): string
    {
        return hash_hmac('sha256', $payload, $this->webhooksConfig->getWebhookSignature());
    }

    private function getOrderPayload(string $status, string $sessionId): array
    {
        return [
            'type' => 'order',
            'checkout_session_id' => $sessionId,
            'permalink_url' => '',
            'status' => $status,
            'refunds' => [],
        ];
    }
}
