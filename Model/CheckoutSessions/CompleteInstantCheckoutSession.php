<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Model\CheckoutSessions;

use Magento\Quote\Api\CartManagementInterface;
use Angeo\OpenAiInstantCheckout\Api\CompleteInstantCheckoutSessionInterface;
use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutResponceStatusesInterface;
use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutSessionDataInterface;
use Angeo\OpenAiInstantCheckout\DataBuilder\InstantCheckoutSessionResponceBuilder;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\MaskedQuoteIdToQuoteIdInterface;
use Magento\Quote\Model\GuestCart\GuestBillingAddressManagement;
use Magento\Quote\Model\Quote\AddressFactory;
use Magento\Sales\Api\OrderRepositoryInterface;
use Angeo\OpenAiInstantCheckout\Service\WebhookDispatcherService;

class CompleteInstantCheckoutSession implements CompleteInstantCheckoutSessionInterface
{
    private const WEBHOOK_ORDER_STATUS = 'order.created';

    public function __construct(
        private readonly CartManagementInterface $cartManagement,
        private readonly CartRepositoryInterface $cartRepository,
        private readonly MaskedQuoteIdToQuoteIdInterface $maskedQuoteIdToQuoteId,
        private readonly InstantCheckoutSessionResponceBuilder $responceBuilder,
        private readonly GuestBillingAddressManagement $billingAddressManagement,
        private readonly AddressFactory $quoteAddressFactory,
        private readonly OrderRepositoryInterface $orderRepository,
        private readonly WebhookDispatcherService $webhookService,
    ) {}

    public function execute(string $sessionId, $buyer, $paymentData): InstantCheckoutSessionDataInterface
    {
        $cartId = $this->maskedQuoteIdToQuoteId->execute($sessionId);
        $cart = $this->cartRepository->get($cartId);

        $billingAddress = $this->quoteAddressFactory->create();
        $billingAddress->setData($this->formatBillingAddress($paymentData['billing_address']));

        $this->billingAddressManagement->assign($sessionId, $billingAddress);

        $cart->getPayment()->importData([
            'method' => $paymentData['provider'],
            'additional_data' => json_encode([
                'stripeToken' => $paymentData['token']
            ]),
        ]);

        $cart->setCustomerFirstname($buyer['first_name']);
            $cart->setCustomerLastname($buyer['last_name']);
            $cart->setCustomerEmail($buyer['email']);

        $cart->getPayment()->importData([
            'method' => $paymentData['provider'],
        ]);

        $cart->collectTotals();
        $this->cartRepository->save($cart);

        $this->cartManagement->submit($cart);
        $this->webhookService->execute(self::WEBHOOK_ORDER_STATUS, $sessionId);

        return $this->responceBuilder->build($sessionId, $cart, InstantCheckoutResponceStatusesInterface::STATUS_COMPLETED);
    }

    private function formatBillingAddress(array $billingAddress): array
    {
        return [
                'firstname' => $billingAddress['name'],
                'lastname' => $billingAddress['lastname'] ?? '',
                'street' => [$billingAddress['line_one'], $billingAddress['line_two']],
                'city' => $billingAddress['city'],
                'region' => $billingAddress['state'],
                'country_id' => $billingAddress['country'],
                'postcode' => $billingAddress['postal_code'],
                'telephone' => $fulfillmentAddress['telephone'] ?? '',
        ];
    }
}
