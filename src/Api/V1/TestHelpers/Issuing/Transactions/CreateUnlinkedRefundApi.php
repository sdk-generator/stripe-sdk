<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Issuing\Transactions;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Transaction;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund\Post;

final class CreateUnlinkedRefundApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Transaction|Error|null {
        /** @var Transaction|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/transactions/create_unlinked_refund',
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
