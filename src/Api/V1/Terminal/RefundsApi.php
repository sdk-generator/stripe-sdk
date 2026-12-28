<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Terminal;

use \stdClass;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\V1\Terminal\Refunds\Post;

final class RefundsApi extends StripeSDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): stdClass|Error|null {
        /** @var stdClass|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/refunds',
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
            responses: [200 => stdClass::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
