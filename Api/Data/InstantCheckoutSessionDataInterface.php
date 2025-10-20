<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Api\Data;

/**
 * @api
 */
interface InstantCheckoutSessionDataInterface
{
    public const string PAYMENT_PROVIDER = 'payment_data';
    public const string BUYER = 'buyer';
    public const string LINE_ITEMS = 'line_items';
    public const string TOTALS = 'totals';
    public const string FULFILLMENT_OPTIONS = 'fulfillment_options';
    public const string MESSAGES = 'messages';
    public const string LINKS = 'links_data';

    /**
     * @return string
     */
    public function getId();

    /**
     * @param string $id
     * @return $this
     */
    public function setId(string $id);

    /**
     * @return array
     */
    public function getPaymentProvider();

    /**
     * @param array $paymentProvider
     * @return $this
     */
    public function setPaymentProvider(array $paymentProvider);

    /**
     * @return string
     */
    public function getStatus();

    /**
     * @param string $status
     * @return $this
     */
    public function setStatus(string $status);

    /**
     * @return string
     */
    public function getCurrency();

    /**
     * @param string $currency
     * @return $this
     */
    public function setCurrency(string $currency);

    /**
     * @return array
     */
    public function getBuyer();

    /**
     * @param array $buyer
     * @return $this
     */
    public function setBuyer(array $buyer);

    /**
     * @return array
     */
    public function getLineItems();

    /**
     * @param array $lineItems
     * @return $this
     */
    public function setLineItems(array $lineItems);

    /**
     * @return array
     */
    public function getTotals();

    /**
     * @param array $totals
     * @return $this
     */
    public function setTotals(array $totals);

    /**
     * @return array
     */
    public function getFulfillmentOptions();

    /**
     * @param array $fulfillmentOptions
     * @return $this
     */
    public function setFulfillmentOptions(array $fulfillmentOptions);

    /**
     * @return array
     */
    public function getMessages();

    /**
     * @param array $messages
     * @return $this
     */
    public function setMessages(array $messages);

    /**
     * @return array
     */
    public function getLinks();

    /**
     * @param array $links
     * @return $this
     */
    public function setLinks(array $links);
}
