<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostSetupIntentsIntentCancelBody, SetupIntent};
use \StripeSDK\Path\IntentPath;

final class V1SetupIntentsCancelApi extends StripeSDK
{
    public static function postByIntent(
        IntentPath $path,
        PostSetupIntentsIntentCancelBody|null $body = null,
        ?Connector $connector = null,
    ): SetupIntent|Error|null {
        /** @var SetupIntent|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/setup_intents/{intent}/cancel',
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
