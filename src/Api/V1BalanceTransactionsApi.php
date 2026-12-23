<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BalanceTransaction, Error, GetBalanceTransactionsResponse200};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{CreatedCurrencyEndingBeforeExpandLimitPayoutSourceStartingAfterTypeQuery, ExpandQuery};

final class V1BalanceTransactionsApi extends StripeSDK
{
    public static function get(
        ?CreatedCurrencyEndingBeforeExpandLimitPayoutSourceStartingAfterTypeQuery $query = null,
        ?Connector $connector = null,
    ): GetBalanceTransactionsResponse200|Error|null {
        /** @var GetBalanceTransactionsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/balance_transactions',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetBalanceTransactionsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): BalanceTransaction|Error|null {
        /** @var BalanceTransaction|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/balance_transactions/{id}',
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
            responses: [200 => BalanceTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
