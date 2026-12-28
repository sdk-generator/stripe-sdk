<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\SetupIntents\ByIntent;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, SetupIntent};
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\VerifyMicrodeposits\Post;
use \StripeSDK\Path\V1\SetupIntents\ByIntent\VerifyMicrodeposits;

final class VerifyMicrodepositsApi extends StripeSDK
{
    public static function postByIntent(
        VerifyMicrodeposits $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): SetupIntent|Error|null {
        /** @var SetupIntent|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/setup_intents/{intent}/verify_microdeposits',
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
            responses: [200 => SetupIntent::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
