<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{AccountSession, Error};
use \StripeSDK\DTOs\V1\AccountSessions\Post;

final class AccountSessionsApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): AccountSession|Error|null {
        /** @var AccountSession|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/account_sessions',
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
            responses: [200 => AccountSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
