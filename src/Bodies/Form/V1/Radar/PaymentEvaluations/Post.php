<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Radar\PaymentEvaluations;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'client_device_metadata_details' => 'nested',
        'customer_details' => 'nested',
        'expand' => 'nested',
        'metadata' => 'deepObject',
        'payment_details' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'customer_details',
        'payment_details',
    ];

    /**
     * Details about the Client Device Metadata to associate with the payment evaluation.
     */
    public \StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\MetadataDetailsDTO $client_device_metadata_details;
    /**
     * Details about the customer associated with the payment evaluation.
     */
    public \StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\CustomerDetailsDTO $customer_details;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\PaymentEvaluationsMetadataMap $metadata;
    /**
     * Details about the payment.
     */
    public \StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\PaymentDetailsDTO $payment_details;
}
