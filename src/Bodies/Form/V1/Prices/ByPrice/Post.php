<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Prices\ByPrice;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'currency_options' => 'nested',
        'expand' => 'nested',
        'metadata' => 'nested',
    ];

    protected const array VALIDATION = [
        'lookup_key' => [
            'maxLength' => 200,
        ],
        'nickname' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Whether the price can be used for new purchases. Defaults to `true`.
     */
    public bool $active;
    /**
     * Prices defined in each available currency option. Each key must be a three-letter [ISO currency code](https://www.iso.org/iso-4217-currency-codes.html) and a [supported currency](https://stripe.com/docs/currencies).
     */
    public \StripeSDK\DTOs\V1\Prices\ByPrice\Post\CurrencyOptionsMap|\SDKGenerator\Runtime\Clear $currency_options;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * A lookup key used to retrieve prices dynamically from a static string. This may be up to 200 characters.
     */
    public string $lookup_key {
        set {
            $this->assigning('lookup_key', $value);
            $this->lookup_key = $value;
        }
    }
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Prices\ByPrice\Post\ByPriceMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * A brief description of the price, hidden from customers.
     */
    public string $nickname {
        set {
            $this->assigning('nickname', $value);
            $this->nickname = $value;
        }
    }
    /**
     * Only required if a [default tax behavior](https://docs.stripe.com/tax/products-prices-tax-categories-tax-behavior#setting-a-default-tax-behavior-(recommended)) was not provided in the Stripe Tax settings. Specifies whether the price is considered inclusive of taxes or exclusive of taxes. One of `inclusive`, `exclusive`, or `unspecified`. Once specified as either `inclusive` or `exclusive`, it cannot be changed.
     */
    public \StripeSDK\Enums\TaxBehavior\CurrencyOptionEnum $tax_behavior;
    /**
     * If set to true, will atomically remove the lookup key from the existing price, and assign it to this price.
     */
    public bool $transfer_lookup_key;
}
