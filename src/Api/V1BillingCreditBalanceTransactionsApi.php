<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BillingCreditBalanceTransaction, Error, GetBillingCreditBalanceTransactionsResponse200};
use \StripeSDK\Path\IdPath2ea17097;
use \StripeSDK\Query\{ExpandQuery, GetBillingCreditBalanceTransactionsQuery};

final class V1BillingCreditBalanceTransactionsApi extends StripeSDK
{
    public static function get(
        ?GetBillingCreditBalanceTransactionsQuery $query = null,
        ?Connector $connector = null,
    ): GetBillingCreditBalanceTransactionsResponse200|Error|null {
        /** @var GetBillingCreditBalanceTransactionsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/credit_balance_transactions',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetBillingCreditBalanceTransactionsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPath2ea17097 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): BillingCreditBalanceTransaction|Error|null {
        /** @var BillingCreditBalanceTransaction|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/credit_balance_transactions/{id}',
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
            responses: [200 => BillingCreditBalanceTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
