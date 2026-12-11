<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\ShippingRates\ByShippingRateToken;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'fixed_amount' => 'nested',
        'metadata' => 'nested',
    ];

    /**
     * Whether the shipping rate can be used for new purchases. Defaults to `true`.
     */
    public bool $active;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Describes a fixed amount to charge for shipping. Must be present if type is `fixed_amount`.
     */
    public \StripeSDK\DTOs\V1\ShippingRates\ByShippingRateToken\Post\FixedAmountDTO $fixed_amount;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\ShippingRates\ByShippingRateToken\Post\ByShippingRateTokenMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * Specifies whether the rate is considered inclusive of taxes or exclusive of taxes. One of `inclusive`, `exclusive`, or `unspecified`.
     */
    public \StripeSDK\Enums\TaxBehavior\CurrencyOptionEnum $tax_behavior;
}
