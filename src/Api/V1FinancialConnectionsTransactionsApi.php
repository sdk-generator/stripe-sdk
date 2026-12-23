<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, FinancialConnectionsTransaction, GetFinancialConnectionsTransactionsResponse200};
use \StripeSDK\Path\TransactionPath;
use \StripeSDK\Query\{ExpandQuery, GetFinancialConnectionsTransactionsQuery};

final class V1FinancialConnectionsTransactionsApi extends StripeSDK
{
    public static function get(
        GetFinancialConnectionsTransactionsQuery $query,
        ?Connector $connector = null,
    ): GetFinancialConnectionsTransactionsResponse200|Error|null {
        /** @var GetFinancialConnectionsTransactionsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/financial_connections/transactions',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetFinancialConnectionsTransactionsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByTransaction(
        TransactionPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): FinancialConnectionsTransaction|Error|null {
        /** @var FinancialConnectionsTransaction|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/financial_connections/transactions/{transaction}',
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
            responses: [200 => FinancialConnectionsTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
