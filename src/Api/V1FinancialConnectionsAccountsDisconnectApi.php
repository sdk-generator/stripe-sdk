<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, FinancialConnectionsAccount, PostFinancialConnectionsAccountsAccountDisconnectBody};
use \StripeSDK\Path\AccountPath;

final class V1FinancialConnectionsAccountsDisconnectApi extends StripeSDK
{
    public static function postByAccount(
        AccountPath $path,
        PostFinancialConnectionsAccountsAccountDisconnectBody|null $body = null,
        ?Connector $connector = null,
    ): FinancialConnectionsAccount|Error|null {
        /** @var FinancialConnectionsAccount|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/financial_connections/accounts/{account}/disconnect',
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
            responses: [200 => FinancialConnectionsAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
