<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Issuing\Settlements\BySettlement;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Settlement;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Settlements\BySettlement\Complete\Post;
use \StripeSDK\Path\V1\TestHelpers\Issuing\Settlements\BySettlement\Complete;

final class CompleteApi extends StripeSDK
{
    public static function postBySettlement(
        Complete $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Settlement|Error|null {
        /** @var Settlement|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/settlements/{settlement}/complete',
            path: $path,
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
