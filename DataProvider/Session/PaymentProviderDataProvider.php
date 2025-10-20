<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\DataProvider\Session;

use Magento\Quote\Model\Quote;

class PaymentProviderDataProvider
{
    public function provide(Quote $quote): array
    {
        return [
            'provider' => 'stripe',
            'supported_payment_methods' => ['card']
        ];
    }
}
