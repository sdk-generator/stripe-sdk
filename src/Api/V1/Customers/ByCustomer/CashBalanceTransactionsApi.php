<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Customers\ByCustomer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{CustomerCashBalanceTransaction, Error};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\CashBalanceTransactions\Get\Response200;
use \StripeSDK\Path\V1\Customers\ByCustomer\CashBalanceTransactions;
use \StripeSDK\Path\V1\Customers\ByCustomer\CashBalanceTransactions\ByTransaction;
use \StripeSDK\Query\V1\Customers\ByCustomer\CashBalanceTransactions\Get;
use \StripeSDK\Query\V1\Customers\ByCustomer\CashBalanceTransactions\ByTransaction\Get as ByTransactionGet;

final class CashBalanceTransactionsApi extends StripeSDK
{
    public static function getByCustomer(
        CashBalanceTransactions $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/cash_balance_transactions',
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCustomerAndTransaction(
        ByTransaction $path,
        ?ByTransactionGet $query = null,
        ?Connector $connector = null,
    ): CustomerCashBalanceTransaction|Error|null {
        /** @var CustomerCashBalanceTransaction|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/cash_balance_transactions/{transaction}',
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
            responses: [200 => CustomerCashBalanceTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
