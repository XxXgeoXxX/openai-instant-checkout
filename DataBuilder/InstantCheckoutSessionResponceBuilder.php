<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\DataBuilder;

use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutSessionDataInterface;
use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutSessionDataInterfaceFactory;
use Magento\Quote\Model\Quote;
use Angeo\OpenAiInstantCheckout\Service\EnrichmentDataService;

class InstantCheckoutSessionResponceBuilder
{
    public function __construct(
        private readonly InstantCheckoutSessionDataInterfaceFactory $sessionData,
        private readonly EnrichmentDataService $dataService
    ) {}

    public function build(string $sessionId, Quote $quote, string $status): InstantCheckoutSessionDataInterface
    {
        $objectData = $this->dataService->execute($quote);
        $sessionData = $this->sessionData->create();
        $sessionData->setId($sessionId);
        $sessionData->setStatus($status);
        $sessionData->setCurrency($quote->getQuoteCurrencyCode());
        $sessionData->setLineItems($objectData[InstantCheckoutSessionDataInterface::LINE_ITEMS]);
        $sessionData->setPaymentProvider($objectData[InstantCheckoutSessionDataInterface::PAYMENT_PROVIDER]);
        $sessionData->setTotals($objectData[InstantCheckoutSessionDataInterface::TOTALS]);
        $sessionData->setFulfillmentOptions($objectData[InstantCheckoutSessionDataInterface::FULFILLMENT_OPTIONS]);
        $sessionData->setMessages($objectData[InstantCheckoutSessionDataInterface::MESSAGES]);
        $sessionData->setLinks($objectData[InstantCheckoutSessionDataInterface::LINKS]);

        return $sessionData;
    }
}
