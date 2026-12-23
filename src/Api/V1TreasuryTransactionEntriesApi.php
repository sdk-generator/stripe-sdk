<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetTreasuryTransactionEntriesResponse200, TreasuryTransactionEntry};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryTransactionEntriesQuery};

final class V1TreasuryTransactionEntriesApi extends StripeSDK
{
    public static function get(
        GetTreasuryTransactionEntriesQuery $query,
        ?Connector $connector = null,
    ): GetTreasuryTransactionEntriesResponse200|Error|null {
        /** @var GetTreasuryTransactionEntriesResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/transaction_entries',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTreasuryTransactionEntriesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TreasuryTransactionEntry|Error|null {
        /** @var TreasuryTransactionEntry|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/transaction_entries/{id}',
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
            responses: [200 => TreasuryTransactionEntry::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
