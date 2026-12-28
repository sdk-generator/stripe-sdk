<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\FinancialConnections\Session;
use \StripeSDK\DTOs\V1\LinkAccountSessions\Post;
use \StripeSDK\Path\V1\LinkAccountSessions\BySession;
use \StripeSDK\Query\V1\LinkAccountSessions\BySession\Get;

final class LinkAccountSessionsApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Session|Error|null {
        /** @var Session|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/link_account_sessions',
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
            responses: [200 => Session::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySession(
        BySession $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Session|Error|null {
        /** @var Session|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/link_account_sessions/{session}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Session::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
