<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\TransactionEntry;
use \StripeSDK\DTOs\V1\Treasury\TransactionEntries\Get\Response200;
use \StripeSDK\Path\V1\Treasury\TransactionEntries\ById;
use \StripeSDK\Query\V1\Treasury\TransactionEntries\Get;
use \StripeSDK\Query\V1\Treasury\TransactionEntries\ById\Get as ByIdGet;

final class TransactionEntriesApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): TransactionEntry|Error|null {
        /** @var TransactionEntry|Error|null $result */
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
            responses: [200 => TransactionEntry::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
