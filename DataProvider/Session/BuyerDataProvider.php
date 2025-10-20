<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\DataProvider\Session;

use Magento\Quote\Model\Quote;

class BuyerDataProvider
{
    public function provide(Quote $quote): array
    {
        return [
            'first_name' => $quote->getCustomerFirstname(),
            'last_name' => $quote->getCustomerLastname(),
            'email' => $quote->getCustomerEmail(),
            'phone_number' => $quote->getShippingAddress()->getTelephone()
        ];
    }
}
