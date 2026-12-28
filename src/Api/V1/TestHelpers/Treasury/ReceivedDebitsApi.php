<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Treasury;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\ReceivedDebit;
use \StripeSDK\DTOs\V1\TestHelpers\Treasury\ReceivedDebits\Post;

final class ReceivedDebitsApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): ReceivedDebit|Error|null {
        /** @var ReceivedDebit|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/treasury/received_debits',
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
            responses: [200 => ReceivedDebit::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
