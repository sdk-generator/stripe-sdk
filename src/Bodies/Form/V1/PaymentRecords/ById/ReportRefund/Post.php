<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\PaymentRecords\ById\ReportRefund;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'amount' => 'nested',
        'expand' => 'nested',
        'metadata' => 'nested',
        'processor_details' => 'nested',
        'refunded' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'outcome',
        'processor_details',
    ];

    /**
     * A positive integer in the [smallest currency unit](https://docs.stripe.com/currencies#zero-decimal) representing how much of this payment to refund. Can refund only up to the remaining, unrefunded amount of the payment.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportRefund\Post\ReportRefundAmountDTO $amount;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * When the reported refund was initiated. Measured in seconds since the Unix epoch.
     * Format: unix-time
     */
    public int $initiated_at;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportRefund\Post\ReportRefundMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * The outcome of the reported refund.
     */
    public \StripeSDK\Enums\Outcome\ReportRefundEnum $outcome;
    /**
     * Processor information for this refund.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportRefund\Post\ProcessorDetailsDTO $processor_details;
    /**
     * Information about the payment attempt refund.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportRefund\Post\ReportRefundRefundedDTO $refunded;
}
