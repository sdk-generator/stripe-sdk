<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Customers\ByCustomer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{CustomerBalanceTransaction, Error};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\BalanceTransactions\Post;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\BalanceTransactions\ByTransaction\Post as BalanceTransactionsByTransactionPost;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\BalanceTransactions\Get\Response200;
use \StripeSDK\Path\V1\Customers\ByCustomer\BalanceTransactions;
use \StripeSDK\Path\V1\Customers\ByCustomer\BalanceTransactions\ByTransaction\{
    Get as ByTransactionGet, Post as ByTransactionPost
};
use \StripeSDK\Query\V1\Customers\ByCustomer\BalanceTransactions\Get;
use \StripeSDK\Query\V1\Customers\ByCustomer\BalanceTransactions\ByTransaction\Get as BalanceTransactionsByTransactionGet;

final class BalanceTransactionsApi extends StripeSDK
{
    public static function getByCustomer(
        BalanceTransactions $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCustomer(
        BalanceTransactions $path,
        Post $body,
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
        ByTransactionGet $path,
        ?BalanceTransactionsByTransactionGet $query = null,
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
        ByTransactionPost $path,
        BalanceTransactionsByTransactionPost|null $body = null,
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
