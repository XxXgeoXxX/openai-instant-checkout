<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\DataProvider\Session;

use Magento\Quote\Model\Quote;
use Magento\Quote\Api\ShippingMethodManagementInterface;

class FulfillmentOptionsDataProvider
{
    public function __construct(
        private readonly ShippingMethodManagementInterface $shippingMethodManagement
    ) {}

    public function provide(Quote $quote): array
    {
        if (!$quote->getIsActive()) {
            return [];
        }

        $shippingMethods = $this->shippingMethodManagement->getList((int) $quote->getId());
        $shipping = [];
        foreach ($shippingMethods as $shippingMethod) {
            $shipping[] = [
                'type' => 'shipping',
                'id' => $shippingMethod->getCarrierCode() . '_' . $shippingMethod->getMethodCode(),
                'title' =>  $shippingMethod->getMethodTitle(),
                'subtitle' => 'Arrives in 4-5 days',
                'carrier' => $shippingMethod->getCarrierTitle(),
                'subtotal' => $shippingMethod->getAmount(),
                'tax' => $shippingMethod->getPriceInclTax() - $shippingMethod->getPriceExclTax(),
                'total' => $shippingMethod->getPriceExclTax(),
            ];
        }
        return $shipping;
    }
}
