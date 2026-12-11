<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Coupons\ByCoupon;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'currency_options' => 'nested',
        'expand' => 'nested',
        'metadata' => 'nested',
    ];

    protected const array VALIDATION = [
        'name' => [
            'maxLength' => 40,
        ],
    ];

    /**
     * Coupons defined in each available currency option (only supported if the coupon is amount-based). Each key must be a three-letter [ISO currency code](https://www.iso.org/iso-4217-currency-codes.html) and a [supported currency](https://stripe.com/docs/currencies).
     */
    public \StripeSDK\DTOs\V1\Coupons\ByCoupon\Post\CurrencyOptionsMap $currency_options;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Coupons\ByCoupon\Post\ByCouponMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * Name of the coupon displayed to customers on, for instance invoices, or receipts. By default the `id` is shown if `name` is not set.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
}
