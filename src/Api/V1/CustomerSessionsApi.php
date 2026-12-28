<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{CustomerSession, Error};
use \StripeSDK\DTOs\V1\CustomerSessions\Post;

final class CustomerSessionsApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): CustomerSession|Error|null {
        /** @var CustomerSession|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customer_sessions',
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
            responses: [200 => CustomerSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
