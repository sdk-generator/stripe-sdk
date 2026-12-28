<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Terminal;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Terminal\ConnectionToken;
use \StripeSDK\DTOs\V1\Terminal\ConnectionTokens\Post;

final class ConnectionTokensApi extends StripeSDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): ConnectionToken|Error|null {
        /** @var ConnectionToken|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/connection_tokens',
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
            responses: [200 => ConnectionToken::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
