<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Model\CheckoutSessions;

use Angeo\OpenAiInstantCheckout\Api\CancelInstantCheckoutSessionInterface;
use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutSessionDataInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\MaskedQuoteIdToQuoteIdInterface;
use Psr\Log\LoggerInterface;
use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutResponceStatusesInterface;
use Angeo\OpenAiInstantCheckout\DataBuilder\InstantCheckoutSessionResponceBuilder;

class CancelInstantCheckoutSession implements CancelInstantCheckoutSessionInterface
{
    public function __construct(
        private readonly CartRepositoryInterface $cartRepository,
        private readonly MaskedQuoteIdToQuoteIdInterface $maskedQuoteIdToQuoteId,
        private readonly InstantCheckoutSessionResponceBuilder $responceBuilder,
        private readonly LoggerInterface $logger
    ) {}

    public function execute(string $sessionId): InstantCheckoutSessionDataInterface
    {
        $cartId = $this->maskedQuoteIdToQuoteId->execute($sessionId);
        $cart = $this->cartRepository->get($cartId);
        if ($cart->getIsActive()) {
            $cart->setIsActive(false);
            $this->cartRepository->save($cart);
            $this->logger->info("Checkout Session ID " . $sessionId . " was canceled.");
        } else {
            $this->logger->info("Checkout Session ID " . $sessionId . " was already canceled.");
        }

        return $this->responceBuilder->build($sessionId, $cart, InstantCheckoutResponceStatusesInterface::STATUS_CANCELED);
    }
}
