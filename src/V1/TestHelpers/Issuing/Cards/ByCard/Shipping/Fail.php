<?php

declare(strict_types=1);

namespace StripeSDK\V1\TestHelpers\Issuing\Cards\ByCard\Shipping;

final class Fail extends \StripeSDK\StripeAPISDK
{
    /** POST /v1/test_helpers/issuing/cards/{card}/shipping/fail [operationId: PostTestHelpersIssuingCardsCardShippingFail] */
    /**
     * Fail a testmode card
     *
     * <p>Updates the shipping status of the specified Issuing <code>Card</code> object to <code>failure</code>.</p>
     */
    public static function post(string $card, \StripeSDK\Bodies\Form\V1\TestHelpers\Issuing\Cards\ByCard\Shipping\Fail\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Issuing\Card|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\TestHelpers\Issuing\Cards\ByCard\Shipping\Fail::class)->post($card, $body);
    }
}
