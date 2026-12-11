<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\PaymentRecords\ById\ReportPaymentAttemptGuaranteed;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'guaranteed_at',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * When the reported payment was guaranteed. Measured in seconds since the Unix epoch.
     * Format: unix-time
     */
    public int $guaranteed_at;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptGuaranteed\Post\ReportPaymentAttemptGuaranteedMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
}
