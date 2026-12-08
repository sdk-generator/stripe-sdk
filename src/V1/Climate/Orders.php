<?php

declare(strict_types=1);

namespace StripeSDK\V1\Climate;

final class Orders extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/climate/orders [operationId: GetClimateOrders] */
    /**
     * List orders
     *
     * <p>Lists all Climate order objects. The orders are returned sorted by creation date, with the
     * most recently created orders appearing first.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Climate\Orders\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Climate\Orders\Get $query = null): \StripeSDK\Responses\V1\Climate\Orders\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Climate\Orders::class)->get($body, $query);
    }

    /** POST /v1/climate/orders [operationId: PostClimateOrders] */
    /**
     * Create an order
     *
     * <p>Creates a Climate order object for a given Climate product. The order will be processed immediately
     * after creation and payment will be deducted your Stripe balance.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Climate\Orders\Post $body): \StripeSDK\DTOs\Climate\Order|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Climate\Orders::class)->post($body);
    }

    /** GET /v1/climate/orders/{order} [operationId: GetClimateOrdersOrder] */
    /**
     * Retrieve an order
     *
     * <p>Retrieves the details of a Climate order object with the given ID.</p>
     */
    public static function getByOrder(string $order, \StripeSDK\Bodies\Form\V1\Climate\Orders\ByOrder\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Climate\Orders\ByOrder\Get $query = null): \StripeSDK\DTOs\Climate\Order|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Climate\Orders::class)->getByOrder($order, $body, $query);
    }

    /** POST /v1/climate/orders/{order} [operationId: PostClimateOrdersOrder] */
    /**
     * Update an order
     *
     * <p>Updates the specified order by setting the values of the parameters passed.</p>
     */
    public static function postByOrder(string $order, \StripeSDK\Bodies\Form\V1\Climate\Orders\ByOrder\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Climate\Order|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Climate\Orders::class)->postByOrder($order, $body);
    }
}
