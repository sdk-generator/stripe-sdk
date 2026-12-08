<?php

declare(strict_types=1);

namespace StripeSDK\V1\Billing;

final class Meters extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/billing/meters [operationId: GetBillingMeters] */
    /**
     * List billing meters
     *
     * <p>Retrieve a list of billing meters.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Billing\Meters\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Billing\Meters\Get $query = null): \StripeSDK\Responses\V1\Billing\Meters\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Billing\Meters::class)->get($body, $query);
    }

    /** POST /v1/billing/meters [operationId: PostBillingMeters] */
    /**
     * Create a billing meter
     *
     * <p>Creates a billing meter.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Billing\Meters\Post $body): \StripeSDK\DTOs\Billing\Meter|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Billing\Meters::class)->post($body);
    }

    /** GET /v1/billing/meters/{id} [operationId: GetBillingMetersId] */
    /**
     * Retrieve a billing meter
     *
     * <p>Retrieves a billing meter given an ID.</p>
     */
    public static function getById(string $id, \StripeSDK\Bodies\Form\V1\Billing\Meters\ById\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Billing\Meters\ById\Get $query = null): \StripeSDK\DTOs\Billing\Meter|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Billing\Meters::class)->getById($id, $body, $query);
    }

    /** POST /v1/billing/meters/{id} [operationId: PostBillingMetersId] */
    /**
     * Update a billing meter
     *
     * <p>Updates a billing meter.</p>
     */
    public static function postById(string $id, \StripeSDK\Bodies\Form\V1\Billing\Meters\ById\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Billing\Meter|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Billing\Meters::class)->postById($id, $body);
    }
}
