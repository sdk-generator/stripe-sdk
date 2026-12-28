<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Charges\ByCharge;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Charge, Error};
use \StripeSDK\DTOs\V1\Charges\ByCharge\Refund\Post;
use \StripeSDK\Path\V1\Charges\ByCharge\Refund;

final class RefundApi extends StripeSDK
{
    public static function postByCharge(
        Refund $path,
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
