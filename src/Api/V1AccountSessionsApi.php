<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{AccountSession, Error, PostAccountSessionsBody};

final class V1AccountSessionsApi extends StripeSDK
{
    public static function post(
        PostAccountSessionsBody $body,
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
