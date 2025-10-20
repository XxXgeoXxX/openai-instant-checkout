<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\DataProvider\Session;

use Magento\Quote\Model\Quote;

class LineItemsDataProvider
{
    public function provide(Quote $quote): array
    {
        $lineItems = [];
        foreach ($quote->getAllVisibleItems() as $item) {
            $lineItems[] = [
                'id' => $item->getId(),
                'item' => [
                    'id' => $item->getSku(),
                    'quantity' => $item->getQtyOrdered(),
                ],
                'base_amount' => $item->getBasePrice(),
                'discount' => $item->getDiscountAmount(),
                'subtotal' => $item->getRowTotal(),
                'tax' => $item->getTaxAmount(),
                'total' => $item->getRowTotalInclTax(),
            ];
        }
        return $lineItems;
    }
}
