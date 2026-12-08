<?php

declare(strict_types=1);

namespace StripeSDK\V1;

final class Charges extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/charges [operationId: GetCharges] */
    /**
     * List all charges
     *
     * <p>Returns a list of charges you’ve previously created. The charges are returned in sorted order, with the most recent charges appearing first.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Charges\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Charges\Get $query = null): \StripeSDK\Responses\V1\Charges\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Charges::class)->get($body, $query);
    }

    /** POST /v1/charges [operationId: PostCharges] */
    /**
     * Create a charge
     *
     * <p>This method is deprecated and will be removed soon. If your integration uses it, you need to update it to use a different payment flow, such as <a href="/docs/payments/payment-intents">the Payment Intents API</a>.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Charges\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Charge|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Charges::class)->post($body);
    }

    /** GET /v1/charges/{charge} [operationId: GetChargesCharge] */
    /**
     * Retrieve a charge
     *
     * <p>Retrieves the details of a charge that has previously been created. Supply the unique charge ID that was returned from your previous request, and Stripe will return the corresponding charge information. The same information is returned when creating or refunding the charge.</p>
     */
    public static function getByCharge(string $charge, \StripeSDK\Bodies\Form\V1\Charges\ByCharge\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Charges\ByCharge\Get $query = null): \StripeSDK\DTOs\Charge|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Charges::class)->getByCharge($charge, $body, $query);
    }

    /** POST /v1/charges/{charge} [operationId: PostChargesCharge] */
    /**
     * Update a charge
     *
     * <p>Updates the specified charge by setting the values of the parameters passed. Any parameters not provided will be left unchanged.</p>
     */
    public static function postByCharge(string $charge, \StripeSDK\Bodies\Form\V1\Charges\ByCharge\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Charge|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Charges::class)->postByCharge($charge, $body);
    }
}
