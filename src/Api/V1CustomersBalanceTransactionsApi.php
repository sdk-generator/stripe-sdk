<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    CustomerBalanceTransaction, Error, GetCustomersCustomerBalanceTransactionsResponse200,
    PostCustomersCustomerBalanceTransactionsBody, PostCustomersCustomerBalanceTransactionsTransactionBody
};
use \StripeSDK\Path\{CustomerPath, CustomerTransactionPath044e861e, CustomerTransactionPathe659f6fa};
use \StripeSDK\Query\{ExpandQuery, GetCustomersCustomerBalanceTransactionsQuery};

final class V1CustomersBalanceTransactionsApi extends StripeSDK
{
    public static function getByCustomer(
        CustomerPath $path,
        ?GetCustomersCustomerBalanceTransactionsQuery $query = null,
        ?Connector $connector = null,
    ): GetCustomersCustomerBalanceTransactionsResponse200|Error|null {
        /** @var GetCustomersCustomerBalanceTransactionsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/balance_transactions',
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
            responses: [200 => GetCustomersCustomerBalanceTransactionsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCustomer(
        CustomerPath $path,
        PostCustomersCustomerBalanceTransactionsBody $body,
        ?Connector $connector = null,
    ): CustomerBalanceTransaction|Error|null {
        /** @var CustomerBalanceTransaction|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/balance_transactions',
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
            responses: [200 => CustomerBalanceTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCustomerAndTransaction(
        CustomerTransactionPath044e861e $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): CustomerBalanceTransaction|Error|null {
        /** @var CustomerBalanceTransaction|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/balance_transactions/{transaction}',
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
            responses: [200 => CustomerBalanceTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCustomerAndTransaction(
        CustomerTransactionPathe659f6fa $path,
        PostCustomersCustomerBalanceTransactionsTransactionBody|null $body = null,
        ?Connector $connector = null,
    ): CustomerBalanceTransaction|Error|null {
        /** @var CustomerBalanceTransaction|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/balance_transactions/{transaction}',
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
            responses: [200 => CustomerBalanceTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
