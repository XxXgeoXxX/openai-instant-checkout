<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <i.gryshkun@gmail.com>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Model\Config\Webhooks;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class WebhooksConfig
{
    private const WEBHOOKS_ENABLED_CONFIG = 'openai_instant_checkout/webhooks_general/enabled';
    private const WEBHOOKS_URL_CONFIG = 'openai_instant_checkout/webhooks_general/url';
    private const WEBHOOKS_SIGNATURE_CONFIG = 'openai_instant_checkout/webhooks_general/secret_signature';
    private const WEBHOOKS_MERCHANT_NAME_CONFIG = 'openai_instant_checkout/webhooks_general/merchant_name';

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {}

    public function isEnabled(): bool
    {
        return (bool) $this->scopeConfig->isSetFlag(self::WEBHOOKS_ENABLED_CONFIG, ScopeInterface::SCOPE_STORE);
    }

    public function getWebhookUrl(): string
    {
        return (string) $this->scopeConfig->getValue(self::WEBHOOKS_URL_CONFIG, ScopeInterface::SCOPE_STORE);
    }

    public function getWebhookSignature(): string
    {
        return (string) $this->scopeConfig->getValue(self::WEBHOOKS_SIGNATURE_CONFIG, ScopeInterface::SCOPE_STORE);
    }

    public function getWebhookMerchantName(): string
    {
        return (string) $this->scopeConfig->getValue(self::WEBHOOKS_MERCHANT_NAME_CONFIG, ScopeInterface::SCOPE_STORE);
    }
}
