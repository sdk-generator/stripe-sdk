<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Sources\BySource;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, SourceTransaction};
use \StripeSDK\DTOs\V1\Sources\BySource\SourceTransactions\Get\Response200;
use \StripeSDK\Path\V1\Sources\BySource\SourceTransactions;
use \StripeSDK\Path\V1\Sources\BySource\SourceTransactions\BySourceTransaction;
use \StripeSDK\Query\V1\Sources\BySource\SourceTransactions\Get;
use \StripeSDK\Query\V1\Sources\BySource\SourceTransactions\BySourceTransaction\Get as BySourceTransactionGet;

final class SourceTransactionsApi extends StripeSDK
{
    public static function getBySource(
        SourceTransactions $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/sources/{source}/source_transactions',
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

    public static function getBySourceAndSourceTransaction(
        BySourceTransaction $path,
        ?BySourceTransactionGet $query = null,
        ?Connector $connector = null,
    ): SourceTransaction|Error|null {
        /** @var SourceTransaction|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/sources/{source}/source_transactions/{source_transaction}',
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
            responses: [200 => SourceTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
