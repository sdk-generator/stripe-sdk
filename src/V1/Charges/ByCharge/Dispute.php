<?php

declare(strict_types=1);

namespace StripeSDK\V1\Charges\ByCharge;

final class Dispute extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/charges/{charge}/dispute [operationId: GetChargesChargeDispute] */
    /**
     * <p>Retrieve a dispute for a specified charge.</p>
     */
    public static function get(string $charge, \StripeSDK\Bodies\Form\V1\Charges\ByCharge\Dispute\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Charges\ByCharge\Dispute\Get $query = null): \StripeSDK\DTOs\Dispute|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Charges\ByCharge\Dispute::class)->get($charge, $body, $query);
    }

    /** POST /v1/charges/{charge}/dispute [operationId: PostChargesChargeDispute] */
    public static function post(string $charge, \StripeSDK\Bodies\Form\V1\Charges\ByCharge\Dispute\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Dispute|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Charges\ByCharge\Dispute::class)->post($charge, $body);
    }
}
