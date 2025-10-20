<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Api\Data;

interface InstantCheckoutResponceStatusesInterface
{
    public const string  STATUS_IN_PROGRESS = 'in_progress';
    public const string  STATUS_NOT_READY_FOR_PAYMENT = 'not_ready_for_payment';
    public const string  STATUS_READY_FOR_PAYMENT = 'ready_for_payment';
    public const string  STATUS_COMPLETED = 'completed';
    public const string  STATUS_CANCELED = 'canceled';
}
