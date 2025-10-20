<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Model\CheckoutSessions;

use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutResponceStatusesInterface;
use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutSessionDataInterface;
use Angeo\OpenAiInstantCheckout\Api\GetInstantCheckoutSessionInterface;
use Angeo\OpenAiInstantCheckout\DataBuilder\InstantCheckoutSessionResponceBuilder;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\MaskedQuoteIdToQuoteIdInterface;

class GetInstantCheckoutSession implements GetInstantCheckoutSessionInterface
{
    public function __construct(
        private readonly CartRepositoryInterface $cartRepository,
        private readonly MaskedQuoteIdToQuoteIdInterface $maskedQuoteIdToQuoteId,
        private readonly InstantCheckoutSessionResponceBuilder $responceBuilder
    ) {}

    public function execute(string $sessionId): InstantCheckoutSessionDataInterface
    {
        $cartId = $this->maskedQuoteIdToQuoteId->execute($sessionId);
        $cart = $this->cartRepository->get($cartId);
        return $this->responceBuilder->build($sessionId, $cart, InstantCheckoutResponceStatusesInterface::STATUS_IN_PROGRESS);
    }
}
