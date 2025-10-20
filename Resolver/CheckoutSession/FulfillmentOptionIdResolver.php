<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Resolver\CheckoutSession;

use Magento\Quote\Model\Quote;

class FulfillmentOptionIdResolver
{
    public function resolve(Quote $quote, string $method): Quote
    {
        $quote->getShippingAddress()
            ->setShippingMethod($method)
            ->setCollectShippingRates(true);

        return $quote;
    }
}
