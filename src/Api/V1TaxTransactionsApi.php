<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, TaxTransaction};
use \StripeSDK\Path\TransactionPath;
use \StripeSDK\Query\ExpandQuery;

final class V1TaxTransactionsApi extends StripeSDK
{
    public static function getByTransaction(
        TransactionPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TaxTransaction|Error|null {
        /** @var TaxTransaction|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/transactions/{transaction}',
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
            responses: [200 => TaxTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
