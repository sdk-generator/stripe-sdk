<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\FinancialConnections;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\FinancialConnections\Transaction;
use \StripeSDK\DTOs\V1\FinancialConnections\Transactions\Get\Response200;
use \StripeSDK\Path\V1\FinancialConnections\Transactions\ByTransaction;
use \StripeSDK\Query\V1\FinancialConnections\Transactions\Get;
use \StripeSDK\Query\V1\FinancialConnections\Transactions\ByTransaction\Get as ByTransactionGet;

final class TransactionsApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByTransaction(
        ByTransaction $path,
        ?ByTransactionGet $query = null,
        ?Connector $connector = null,
    ): Transaction|Error|null {
        /** @var Transaction|Error|null $result */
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
            responses: [200 => Transaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
