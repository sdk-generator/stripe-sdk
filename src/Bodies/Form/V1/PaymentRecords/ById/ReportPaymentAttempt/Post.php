<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\PaymentRecords\ById\ReportPaymentAttempt;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'canceled' => 'nested',
        'expand' => 'nested',
        'failed' => 'nested',
        'guaranteed' => 'nested',
        'metadata' => 'nested',
        'payment_method_details' => 'nested',
        'shipping_details' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'initiated_at',
    ];

    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Information about the payment attempt cancelation.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\ReportPaymentAttemptCanceledDTO $canceled;
    /**
     * An arbitrary string attached to the object. Often useful for displaying to users.
     */
    public string $description {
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
     * Information about the payment attempt failure.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\ReportPaymentAttemptFailedDTO $failed;
    /**
     * Information about the payment attempt guarantee.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\ReportPaymentAttemptGuaranteedDTO $guaranteed;
    /**
     * When the reported payment was initiated. Measured in seconds since the Unix epoch.
     * Format: unix-time
     */
    public int $initiated_at;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\ReportPaymentAttemptMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * The outcome of the reported payment.
     */
    public \StripeSDK\Enums\Outcome\ReportPaymentEnum $outcome;
    /**
     * Information about the Payment Method debited for this payment.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\MethodDetailsDTO $payment_method_details;
    /**
     * Shipping information for this payment.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\ShippingDetailsDTO $shipping_details;
}
