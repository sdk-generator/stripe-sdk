<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, FinancialConnectionsAccount, GetLinkedAccountsResponse200};
use \StripeSDK\Path\AccountPath;
use \StripeSDK\Query\{AccountHolderEndingBeforeExpandLimitSessionStartingAfterQuery, ExpandQuery};

final class V1LinkedAccountsApi extends StripeSDK
{
    public static function get(
        ?AccountHolderEndingBeforeExpandLimitSessionStartingAfterQuery $query = null,
        ?Connector $connector = null,
    ): GetLinkedAccountsResponse200|Error|null {
        /** @var GetLinkedAccountsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/linked_accounts',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetLinkedAccountsResponse200::class, 'default' => Error::class],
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
            uri: '/v1/linked_accounts/{account}',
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
