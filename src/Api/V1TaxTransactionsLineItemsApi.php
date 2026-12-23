<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetTaxTransactionsTransactionLineItemsResponse200};
use \StripeSDK\Path\TransactionPath;
use \StripeSDK\Query\EndingBeforeExpandLimitStartingAfterQueryda523e12;

final class V1TaxTransactionsLineItemsApi extends StripeSDK
{
    public static function getByTransaction(
        TransactionPath $path,
        ?EndingBeforeExpandLimitStartingAfterQueryda523e12 $query = null,
        ?Connector $connector = null,
    ): GetTaxTransactionsTransactionLineItemsResponse200|Error|null {
        /** @var GetTaxTransactionsTransactionLineItemsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/transactions/{transaction}/line_items',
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
            responses: [200 => GetTaxTransactionsTransactionLineItemsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
