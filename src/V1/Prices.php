<?php

declare(strict_types=1);

namespace StripeSDK\V1;

final class Prices extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/prices [operationId: GetPrices] */
    /**
     * List all prices
     *
     * <p>Returns a list of your active prices, excluding <a href="/docs/products-prices/pricing-models#inline-pricing">inline prices</a>. For the list of inactive prices, set <code>active</code> to false.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Prices\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Prices\Get $query = null): \StripeSDK\Responses\V1\Prices\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Prices::class)->get($body, $query);
    }

    /** POST /v1/prices [operationId: PostPrices] */
    /**
     * Create a price
     *
     * <p>Creates a new <a href="https://docs.stripe.com/api/prices">Price</a> for an existing <a href="https://docs.stripe.com/api/products">Product</a>. The Price can be recurring or one-time.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Prices\Post $body): \StripeSDK\DTOs\Price|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Prices::class)->post($body);
    }

    /** GET /v1/prices/{price} [operationId: GetPricesPrice] */
    /**
     * Retrieve a price
     *
     * <p>Retrieves the price with the given ID.</p>
     */
    public static function getByPrice(string $price, \StripeSDK\Bodies\Form\V1\Prices\ByPrice\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Prices\ByPrice\Get $query = null): \StripeSDK\DTOs\Price|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Prices::class)->getByPrice($price, $body, $query);
    }

    /** POST /v1/prices/{price} [operationId: PostPricesPrice] */
    /**
     * Update a price
     *
     * <p>Updates the specified price by setting the values of the parameters passed. Any parameters not provided are left unchanged.</p>
     */
    public static function postByPrice(string $price, \StripeSDK\Bodies\Form\V1\Prices\ByPrice\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Price|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Prices::class)->postByPrice($price, $body);
    }
}
