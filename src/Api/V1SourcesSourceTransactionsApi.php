<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetSourcesSourceSourceTransactionsResponse200, SourceTransaction};
use \StripeSDK\Path\{SourcePath, SourceSourceTransactionPath};
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1SourcesSourceTransactionsApi extends StripeSDK
{
    public static function getBySource(
        SourcePath $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetSourcesSourceSourceTransactionsResponse200|Error|null {
        /** @var GetSourcesSourceSourceTransactionsResponse200|Error|null $result */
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
            responses: [200 => GetSourcesSourceSourceTransactionsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySourceAndSourceTransaction(
        SourceSourceTransactionPath $path,
        ?ExpandQuery $query = null,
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
