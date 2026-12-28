<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Refunds\ByRefund;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Refund};
use \StripeSDK\DTOs\V1\Refunds\ByRefund\Cancel\Post;

final class CancelApi extends StripeSDK
{
    public static function postByRefund(
        string $refund,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Refund|Error|null {
        /** @var Refund|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/refunds/{refund}/cancel',
            path: new UriParams(['refund' => $refund]),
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
            responses: [200 => Refund::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
