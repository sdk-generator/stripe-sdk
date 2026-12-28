<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Issuing;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Settlement;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Settlements\Post;

final class SettlementsApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Settlement|Error|null {
        /** @var Settlement|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/settlements',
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
            responses: [200 => Settlement::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
