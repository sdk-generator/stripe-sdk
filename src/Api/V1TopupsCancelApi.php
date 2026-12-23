<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Topup};
use \StripeSDK\DTOs\V1\Topups\ByTopup\Cancel\Post;
use \StripeSDK\Path\TopupPath;

final class V1TopupsCancelApi extends StripeSDK
{
    public static function postByTopup(
        TopupPath $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Topup|Error|null {
        /** @var Topup|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/topups/{topup}/cancel',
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
            responses: [200 => Topup::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
