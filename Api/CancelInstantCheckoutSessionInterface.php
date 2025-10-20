<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Api;

use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutSessionDataInterface;

/**
 * @api
 */
interface CancelInstantCheckoutSessionInterface
{
    /**
     * @param string $sessionId
     * @return InstantCheckoutSessionDataInterface
     */
    public function execute(string $sessionId): InstantCheckoutSessionDataInterface;
}
