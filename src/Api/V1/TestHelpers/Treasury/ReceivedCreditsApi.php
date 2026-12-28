<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Treasury;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\ReceivedCredit;
use \StripeSDK\DTOs\V1\TestHelpers\Treasury\ReceivedCredits\Post;

final class ReceivedCreditsApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): ReceivedCredit|Error|null {
        /** @var ReceivedCredit|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/treasury/received_credits',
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
            responses: [200 => ReceivedCredit::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
