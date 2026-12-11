<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\PaymentRecords\ById\ReportPaymentAttemptCanceled;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'canceled_at',
    ];

    /**
     * When the reported payment was canceled. Measured in seconds since the Unix epoch.
     * Format: unix-time
     */
    public int $canceled_at;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptCanceled\Post\ReportPaymentAttemptCanceledMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
}
