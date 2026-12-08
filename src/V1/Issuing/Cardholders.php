<?php

declare(strict_types=1);

namespace StripeSDK\V1\Issuing;

final class Cardholders extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/issuing/cardholders [operationId: GetIssuingCardholders] */
    /**
     * List all cardholders
     *
     * <p>Returns a list of Issuing <code>Cardholder</code> objects. The objects are sorted in descending order by creation date, with the most recently created object appearing first.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Issuing\Cardholders\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Issuing\Cardholders\Get $query = null): \StripeSDK\Responses\V1\Issuing\Cardholders\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Issuing\Cardholders::class)->get($body, $query);
    }

    /** POST /v1/issuing/cardholders [operationId: PostIssuingCardholders] */
    /**
     * Create a cardholder
     *
     * <p>Creates a new Issuing <code>Cardholder</code> object that can be issued cards.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Issuing\Cardholders\Post $body): \StripeSDK\DTOs\Issuing\Cardholder|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Issuing\Cardholders::class)->post($body);
    }

    /** GET /v1/issuing/cardholders/{cardholder} [operationId: GetIssuingCardholdersCardholder] */
    /**
     * Retrieve a cardholder
     *
     * <p>Retrieves an Issuing <code>Cardholder</code> object.</p>
     */
    public static function getByCardholder(string $cardholder, \StripeSDK\Bodies\Form\V1\Issuing\Cardholders\ByCardholder\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Issuing\Cardholders\ByCardholder\Get $query = null): \StripeSDK\DTOs\Issuing\Cardholder|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Issuing\Cardholders::class)->getByCardholder($cardholder, $body, $query);
    }

    /** POST /v1/issuing/cardholders/{cardholder} [operationId: PostIssuingCardholdersCardholder] */
    /**
     * Update a cardholder
     *
     * <p>Updates the specified Issuing <code>Cardholder</code> object by setting the values of the parameters passed. Any parameters not provided will be left unchanged.</p>
     */
    public static function postByCardholder(string $cardholder, \StripeSDK\Bodies\Form\V1\Issuing\Cardholders\ByCardholder\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Issuing\Cardholder|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Issuing\Cardholders::class)->postByCardholder($cardholder, $body);
    }
}
