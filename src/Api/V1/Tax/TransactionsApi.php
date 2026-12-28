<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Tax;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Tax\Transaction;
use \StripeSDK\Path\V1\Tax\Transactions\ByTransaction;
use \StripeSDK\Query\V1\Tax\Transactions\ByTransaction\Get;

final class TransactionsApi extends StripeSDK
{
    public static function getByTransaction(
        ByTransaction $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Transaction|Error|null {
        /** @var Transaction|Error|null $result */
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
            responses: [200 => Transaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
