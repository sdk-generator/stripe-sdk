<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Issuing\Cards\ByCard\Shipping;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Card;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Cards\ByCard\Shipping\Ship\Post;
use \StripeSDK\Path\V1\TestHelpers\Issuing\Cards\ByCard\Shipping\Ship;

final class ShipApi extends StripeSDK
{
    public static function postByCard(
        Ship $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Card|Error|null {
        /** @var Card|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/cards/{card}/shipping/ship',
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
            responses: [200 => Card::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
