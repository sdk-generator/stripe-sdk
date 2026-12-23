<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, IssuingCard, PostTestHelpersIssuingCardsCardShippingSubmitBody};
use \StripeSDK\Path\CardPath;

final class V1TestHelpersIssuingCardsShippingSubmitApi extends StripeSDK
{
    public static function postByCard(
        CardPath $path,
        PostTestHelpersIssuingCardsCardShippingSubmitBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingCard|Error|null {
        /** @var IssuingCard|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/cards/{card}/shipping/submit',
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
