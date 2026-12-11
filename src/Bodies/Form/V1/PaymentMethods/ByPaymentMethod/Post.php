<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\PaymentMethods\ByPaymentMethod;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'billing_details' => 'nested',
        'card' => 'nested',
        'expand' => 'nested',
        'metadata' => 'nested',
        'us_bank_account' => 'nested',
    ];

    /**
     * This field indicates whether this payment method can be shown again to its customer in a checkout flow. Stripe products such as Checkout and Elements use this field to determine whether a payment method can be shown as a saved payment method in a checkout flow. The field defaults to `unspecified`.
     */
    public \StripeSDK\Enums\AllowRedisplayEnum $allow_redisplay;
    /**
     * Billing information associated with the PaymentMethod that may be used or required by particular types of payment methods.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\BillingDetailsDTO $billing_details;
    /**
     * If this is a `card` PaymentMethod, this hash contains the user's card details.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\ByPaymentMethodCardDTO $card;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\ByPaymentMethodMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * If this is an `us_bank_account` PaymentMethod, this hash contains details about the US bank account payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\BankAccountDTO $us_bank_account;
}
