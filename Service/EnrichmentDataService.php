<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Service;

use Magento\Quote\Model\Quote;

class EnrichmentDataService
{
    public function __construct(
        private readonly array $providers
    ) {}

    public function execute(Quote $quote): array
    {
        return array_map(function ($provider) use ($quote) {
            return $provider->provide($quote);
        }, $this->providers);
    }
}
