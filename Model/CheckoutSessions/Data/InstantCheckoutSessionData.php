<?php

/**
 * @copyright Copyright (c) 2025 Ievgenii Gryshkun
 * @author    Ievgenii Gryshkun <info@angeo.dev>
 * @license   MIT
 */

declare(strict_types=1);

namespace Angeo\OpenAiInstantCheckout\Model\CheckoutSessions\Data;

use Angeo\OpenAiInstantCheckout\Api\Data\InstantCheckoutSessionDataInterface;

class InstantCheckoutSessionData implements InstantCheckoutSessionDataInterface
{
    private string $id;
    private array $paymentProvider = [];
    private string $status;
    private string $currency = '';
    private array $lineItems = [];
    private array $totals = [];
    private array $fulfillmentOptions = [];
    private array $messages = [];
    private array $links = [];
    private array $buyer = [];

    /**
     * @return string
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param string $id
     * @return $this
     */
    public function setId(string $id)
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @return array
     */
    public function getPaymentProvider()
    {
        return $this->paymentProvider;
    }

    /**
     * @param array $paymentProvider
     * @return $this
     */
    public function setPaymentProvider(array $paymentProvider)
    {
        $this->paymentProvider = $paymentProvider;
        return $this;
    }

    /**
     * @return string
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * @param string $status
     * @return $this
     */
    public function setStatus(string $status)
    {
        $this->status = $status;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getCurrency()
    {
        return $this->currency;
    }

    /**
     * Set Currency
     *
     * @param string $currency
     * @return $this
     */
    public function setCurrency(string $currency)
    {
        $this->currency = $currency;
        return $this;
    }

    /**
     * @return array
     */
    public function getLineItems()
    {
        return $this->lineItems;
    }

    /**
     * @param array $lineItems
     * @return $this
     */
    public function setLineItems(array $lineItems)
    {
        $this->lineItems = $lineItems;
        return $this;
    }

    /**
     * @return array
     */
    public function getTotals()
    {
        return $this->totals;
    }

    /**
     * @param array $totals
     * @return $this
     */
    public function setTotals(array $totals)
    {
        $this->totals = $totals;
        return $this;
    }

    /**
     * @return array
     */
    public function getFulfillmentOptions()
    {
        return $this->fulfillmentOptions;
    }

    /**
     * @param array $fulfillmentOptions
     * @return $this
     */
    public function setFulfillmentOptions(array $fulfillmentOptions)
    {
        $this->fulfillmentOptions = $fulfillmentOptions;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getMessages()
    {
        return $this->messages;
    }

    /**
     * @param string $messages
     * @return $this
     */
    public function setMessages(array $messages)
    {
        $this->messages = $messages;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getLinks()
    {
        return $this->links;
    }

    /**
     * @param array $links
     * @return $this
     */
    public function setLinks(array $links)
    {
        $this->links = $links;
        return $this;
    }

    public function getBuyer()
    {
        return $this->buyer;
    }

    public function setBuyer(array $buyer)
    {
        $this->buyer = $buyer;
        return $this;
    }
}
