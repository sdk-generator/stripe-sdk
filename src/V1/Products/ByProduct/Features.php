<?php

declare(strict_types=1);

namespace StripeSDK\V1\Products\ByProduct;

final class Features extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/products/{product}/features [operationId: GetProductsProductFeatures] */
    /**
     * List all features attached to a product
     *
     * <p>Retrieve a list of features for a product</p>
     */
    public static function get(string $product, \StripeSDK\Bodies\Form\V1\Products\ByProduct\Features\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Products\ByProduct\Features\Get $query = null): \StripeSDK\Responses\V1\Products\ByProduct\Features\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Products\ByProduct\Features::class)->get($product, $body, $query);
    }

    /** POST /v1/products/{product}/features [operationId: PostProductsProductFeatures] */
    /**
     * Attach a feature to a product
     *
     * <p>Creates a product_feature, which represents a feature attachment to a product</p>
     */
    public static function post(string $product, \StripeSDK\Bodies\Form\V1\Products\ByProduct\Features\Post $body): \StripeSDK\DTOs\ProductFeature|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Products\ByProduct\Features::class)->post($product, $body);
    }

    /** DELETE /v1/products/{product}/features/{id} [operationId: DeleteProductsProductFeaturesId] */
    /**
     * Remove a feature from a product
     *
     * <p>Deletes the feature attachment to a product</p>
     */
    public static function deleteById(\StripeSDK\PathParams\V1\Products\ByProduct\Features\ById $identifier, \StripeSDK\Bodies\Form\V1\Products\ByProduct\Features\ById\Delete|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Deleted\ProductFeature|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Products\ByProduct\Features::class)->deleteById($identifier, $body);
    }

    /** GET /v1/products/{product}/features/{id} [operationId: GetProductsProductFeaturesId] */
    /**
     * Retrieve a product_feature
     *
     * <p>Retrieves a product_feature, which represents a feature attachment to a product</p>
     */
    public static function getById(\StripeSDK\PathParams\V1\Products\ByProduct\Features\ById $identifier, \StripeSDK\Bodies\Form\V1\Products\ByProduct\Features\ById\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Products\ByProduct\Features\ById\Get $query = null): \StripeSDK\DTOs\ProductFeature|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Products\ByProduct\Features::class)->getById($identifier, $body, $query);
    }
}
