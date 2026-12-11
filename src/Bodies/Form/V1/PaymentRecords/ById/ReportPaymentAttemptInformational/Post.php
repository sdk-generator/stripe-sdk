<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\PaymentRecords\ById\ReportPaymentAttemptInformational;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'customer_details' => 'nested',
        'description' => 'nested',
        'expand' => 'nested',
        'metadata' => 'nested',
        'shipping_details' => 'nested',
    ];

    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Customer information for this payment.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post\CustomerDetailsDTO $customer_details;
    /**
     * An arbitrary string attached to the object. Often useful for displaying to users.
     */
    public string|\SDKGenerator\Runtime\Clear $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post\ReportPaymentAttemptInformationalMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * Shipping information for this payment.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post\ShippingDetailsDTO|\SDKGenerator\Runtime\Clear $shipping_details;
}
