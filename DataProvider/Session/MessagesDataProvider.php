<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\DataProvider\Session;

use Magento\Quote\Model\Quote;

class MessagesDataProvider
{
    public function provide(Quote $quote): array
    {
        $messages = [];
        foreach ($quote->getMessages() as $message) {
            $messages[] = [
                'type' => $message->getType(),
                'code' => $message->getCode(),
                'content' => $message->getText(),
            ];
        }
        return $messages;
    }
}
