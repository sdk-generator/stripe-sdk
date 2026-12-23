<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetIssuingTransactionsResponse200, IssuingTransaction, PostIssuingTransactionsTransactionBody
};
use \StripeSDK\Path\TransactionPath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingTransactionsQuery};

final class V1IssuingTransactionsApi extends StripeSDK
{
    public static function get(
        ?GetIssuingTransactionsQuery $query = null,
        ?Connector $connector = null,
    ): GetIssuingTransactionsResponse200|Error|null {
        /** @var GetIssuingTransactionsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/transactions',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetIssuingTransactionsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByTransaction(
        TransactionPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): IssuingTransaction|Error|null {
        /** @var IssuingTransaction|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/transactions/{transaction}',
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
            responses: [200 => IssuingTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByTransaction(
        TransactionPath $path,
        PostIssuingTransactionsTransactionBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingTransaction|Error|null {
        /** @var IssuingTransaction|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/transactions/{transaction}',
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
            responses: [200 => IssuingTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
