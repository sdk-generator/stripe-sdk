<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetTreasuryTransactionsResponse200, TreasuryTransaction};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryTransactionsQuery};

final class V1TreasuryTransactionsApi extends StripeSDK
{
    public static function get(
        GetTreasuryTransactionsQuery $query,
        ?Connector $connector = null,
    ): GetTreasuryTransactionsResponse200|Error|null {
        /** @var GetTreasuryTransactionsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/transactions',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTreasuryTransactionsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TreasuryTransaction|Error|null {
        /** @var TreasuryTransaction|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/transactions/{id}',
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
            responses: [200 => TreasuryTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
