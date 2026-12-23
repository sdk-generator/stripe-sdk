<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, FinancialConnectionsAccount, GetFinancialConnectionsAccountsResponse200};
use \StripeSDK\Path\AccountPath;
use \StripeSDK\Query\{AccountHolderEndingBeforeExpandLimitSessionStartingAfterQuery, ExpandQuery};

final class V1FinancialConnectionsAccountsApi extends StripeSDK
{
    public static function get(
        ?AccountHolderEndingBeforeExpandLimitSessionStartingAfterQuery $query = null,
        ?Connector $connector = null,
    ): GetFinancialConnectionsAccountsResponse200|Error|null {
        /** @var GetFinancialConnectionsAccountsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/financial_connections/accounts',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetFinancialConnectionsAccountsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByAccount(
        AccountPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): FinancialConnectionsAccount|Error|null {
        /** @var FinancialConnectionsAccount|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/financial_connections/accounts/{account}',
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
            responses: [200 => FinancialConnectionsAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
