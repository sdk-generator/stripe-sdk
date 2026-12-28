<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Billing;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\CreditBalanceTransaction;
use \StripeSDK\DTOs\V1\Billing\CreditBalanceTransactions\Get\Response200;
use \StripeSDK\Path\V1\Billing\CreditBalanceTransactions\ById;
use \StripeSDK\Query\V1\Billing\CreditBalanceTransactions\Get;
use \StripeSDK\Query\V1\Billing\CreditBalanceTransactions\ById\Get as ByIdGet;

final class CreditBalanceTransactionsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): CreditBalanceTransaction|Error|null {
        /** @var CreditBalanceTransaction|Error|null $result */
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
            responses: [200 => CreditBalanceTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
