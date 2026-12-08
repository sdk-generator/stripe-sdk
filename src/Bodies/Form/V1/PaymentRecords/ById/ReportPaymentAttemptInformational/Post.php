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

    /**
     * Customer information for this payment.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post\CustomerDetailsDTO $customer_details;
    /**
     * An arbitrary string attached to the object. Often useful for displaying to users.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post\ReportPaymentAttemptInformationalDescriptionDTO $description;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post\ReportPaymentAttemptInformationalMetadataDTO $metadata;
    /**
     * Shipping information for this payment.
     */
    public \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post\ShippingDetailsDTO $shipping_details;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'expand' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->expand = new \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
