<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{CustomerCashBalanceTransaction, Error, GetCustomersCustomerCashBalanceTransactionsResponse200};
use \StripeSDK\Path\{CustomerPath, CustomerTransactionPath044e861e};
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1CustomersCashBalanceTransactionsApi extends StripeSDK
{
    public static function getByCustomer(
        CustomerPath $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetCustomersCustomerCashBalanceTransactionsResponse200|Error|null {
        /** @var GetCustomersCustomerCashBalanceTransactionsResponse200|Error|null $result */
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
            responses: [200 => GetCustomersCustomerCashBalanceTransactionsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCustomerAndTransaction(
        CustomerTransactionPath044e861e $path,
        ?ExpandQuery $query = null,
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
