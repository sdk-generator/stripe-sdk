<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, IssuingCard, PostTestHelpersIssuingCardsCardShippingDeliverBody};
use \StripeSDK\Path\CardPath;

final class V1TestHelpersIssuingCardsShippingDeliverApi extends StripeSDK
{
    public static function postByCard(
        CardPath $path,
        PostTestHelpersIssuingCardsCardShippingDeliverBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingCard|Error|null {
        /** @var IssuingCard|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/cards/{card}/shipping/deliver',
            path: $path,
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => IssuingCard::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
