<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Tax\Transactions;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Tax\Transaction;
use \StripeSDK\DTOs\V1\Tax\Transactions\CreateFromCalculation\Post;

final class CreateFromCalculationApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Transaction|Error|null {
        /** @var Transaction|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tax/transactions/create_from_calculation',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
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
