<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostSetupIntentsIntentConfirmBody, SetupIntent};
use \StripeSDK\Path\IntentPath;

final class V1SetupIntentsConfirmApi extends StripeSDK
{
    public static function postByIntent(
        IntentPath $path,
        PostSetupIntentsIntentConfirmBody|null $body = null,
        ?Connector $connector = null,
    ): SetupIntent|Error|null {
        /** @var SetupIntent|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/setup_intents/{intent}/confirm',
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
