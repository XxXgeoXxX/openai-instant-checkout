<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\DataProvider\Session;

use Magento\Quote\Model\Quote;

class TotalsDataProvider
{
    public function provide(Quote $quote): array
    {
        $totals = [];

        if (!$quote->getIsActive()) {
            return $totals;
        }

        foreach ($quote->getTotals() as $total) {
            $totals[] = [
                'type' => $total->getCode(),
                'display_text' => $total->getTitle()->getText(),
                'amount' => $total->getValue()
            ];
        }
        return $totals;
    }
}
