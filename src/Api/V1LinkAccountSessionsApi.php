<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, FinancialConnectionsSession, PostLinkAccountSessionsBody};
use \StripeSDK\Path\SessionPath1ca558d2;
use \StripeSDK\Query\ExpandQuery;

final class V1LinkAccountSessionsApi extends StripeSDK
{
    public static function post(
        PostLinkAccountSessionsBody $body,
        ?Connector $connector = null,
    ): FinancialConnectionsSession|Error|null {
        /** @var FinancialConnectionsSession|Error|null $result */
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
            responses: [200 => FinancialConnectionsSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySession(
        SessionPath1ca558d2 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): FinancialConnectionsSession|Error|null {
        /** @var FinancialConnectionsSession|Error|null $result */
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
            responses: [200 => FinancialConnectionsSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
