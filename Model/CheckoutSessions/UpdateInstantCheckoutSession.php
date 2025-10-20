<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Model\CheckoutSessions;

use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\MaskedQuoteIdToQuoteIdInterface;
use Magento\Framework\Webapi\Rest\Request;
use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutResponceStatusesInterface;
use Angeo\OpenAiInstantCheckout\Api\UpdateInstantCheckoutSessionInterface;
use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutSessionDataInterface;
use Angeo\OpenAiInstantCheckout\DataBuilder\InstantCheckoutSessionResponceBuilder;

class UpdateInstantCheckoutSession implements UpdateInstantCheckoutSessionInterface
{
    public function __construct(
        private readonly CartRepositoryInterface $cartRepository,
        private readonly MaskedQuoteIdToQuoteIdInterface $maskedQuoteIdToQuoteId,
        private readonly InstantCheckoutSessionResponceBuilder $responceBuilder,
        private readonly Request $request,
        private readonly array $resolvers = []
    ) {}

    public function execute(string $sessionId): InstantCheckoutSessionDataInterface
    {
        $cartId = $this->maskedQuoteIdToQuoteId->execute($sessionId);
        $cart = $this->cartRepository->get($cartId);
        $data = $this->request->getBodyParams();

        foreach ($data as $resolverName => $input) {
            $this->resolvers[$resolverName]->resolve($cart, $input);
        }

        $cart->collectTotals();
        $this->cartRepository->save($cart);

        return $this->responceBuilder->build($sessionId, $cart, InstantCheckoutResponceStatusesInterface::STATUS_IN_PROGRESS);
    }
}
