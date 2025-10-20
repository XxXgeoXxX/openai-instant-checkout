<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Model\CheckoutSessions;

use Angeo\OpenAiInstantCheckout\Api\CreateInstantCheckoutSessionInterface;
use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutResponceStatusesInterface;
use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutSessionDataInterface;
use Angeo\OpenAiInstantCheckout\DataBuilder\InstantCheckoutSessionResponceBuilder;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\GuestCartManagementInterface;
use Magento\Quote\Model\Cart\Data\AddProductsToCartOutput;
use Magento\Quote\Model\Cart\Data\CartItemFactory;
use Magento\Quote\Model\Cart\AddProductsToCart;
use Magento\Quote\Model\ShippingAddressManagementInterface;
use Magento\Quote\Model\Quote\AddressFactory;
use Magento\Quote\Model\GuestCart\GuestCartResolver;
use Magento\Quote\Model\QuoteIdMaskFactory;
use Magento\Framework\Math\Random;
use Magento\Store\Model\StoreManagerInterface;

class CreateInstantCheckoutSession implements CreateInstantCheckoutSessionInterface
{
    public function __construct(
        private readonly GuestCartManagementInterface $guestCartManagement,
        private readonly CartRepositoryInterface $cartRepository,
        private readonly InstantCheckoutSessionResponceBuilder $responceBuilder,
        private readonly AddProductsToCart $addProductsToCartService,
        private readonly ShippingAddressManagementInterface $shippingAddressManagement,
        private readonly AddressFactory $quoteAddressFactory,
        private readonly GuestCartResolver $guestCartResolver,
        private readonly QuoteIdMaskFactory $quoteIdMaskFactory,
        private readonly Random $randomDataGenerator,
        private readonly StoreManagerInterface $storeManager,
    ) {}

    public function execute($items, $fulfillmentAddress = null): InstantCheckoutSessionDataInterface
    {
        $maskedQuoteId = $this->randomDataGenerator->getUniqueHash();
        $this->guestCartResolver->resolve($maskedQuoteId);
        $cartItems = [];
        $cartItemFactory = new CartItemFactory();
        foreach ($items as $item) {
            $cartItems[] = $cartItemFactory->create(['sku' => $item['id'], 'quantity' => $item['quantity']]);
        }

        $addProductsToCartOutput = $this->addProductsToCartService->execute($maskedQuoteId, $cartItems);

        $cartId = $addProductsToCartOutput->getCart()->getId();
        $shippingAddress = $this->quoteAddressFactory->create();
        $shippingAddress->setData($this->convertFulfillmentInShipping($fulfillmentAddress));

        $this->shippingAddressManagement->assign($cartId, $shippingAddress);

        // reload updated cart & trigger quote re-evaluation after address change
        $cart = $this->cartRepository->get($cartId);
        $cart->setStoreId($this->storeManager->getStore()->getId());
        $cart->collectTotals();
        $this->cartRepository->save($cart);

        return $this->responceBuilder->build($maskedQuoteId, $cart, InstantCheckoutResponceStatusesInterface::STATUS_IN_PROGRESS);
    }

    private function convertFulfillmentInShipping(array $fulfillmentAddress): array
    {
        return [
                'firstname' => $fulfillmentAddress['name'],
                'lastname' => $fulfillmentAddress['lastname'] ?? '',
                'street' => [$fulfillmentAddress['line_one'], $fulfillmentAddress['line_two']],
                'city' => $fulfillmentAddress['city'],
                'region' => $fulfillmentAddress['state'],
                'country_id' => $fulfillmentAddress['country'],
                'postcode' => $fulfillmentAddress['postal_code'],
                'telephone' => $fulfillmentAddress['telephone'] ?? '',
        ];
    }
}
