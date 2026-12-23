<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Charge, Error};
use \StripeSDK\DTOs\V1\Charges\ByCharge\Refund\Post;
use \StripeSDK\Path\ChargePath2d7acaf8;

final class V1ChargesRefundApi extends StripeSDK
{
    public static function postByCharge(
        ChargePath2d7acaf8 $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Charge|Error|null {
        /** @var Charge|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/charges/{charge}/refund',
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
            responses: [200 => Charge::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
