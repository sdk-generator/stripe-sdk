<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetSetupIntentsResponse200, PostSetupIntentsBody, PostSetupIntentsIntentBody, SetupIntent};
use \StripeSDK\Path\IntentPath;
use \StripeSDK\Query\{GetSetupIntentsIntentQuery, GetSetupIntentsQuery};

final class V1SetupIntentsApi extends StripeSDK
{
    public static function get(
        ?GetSetupIntentsQuery $query = null,
        ?Connector $connector = null,
    ): GetSetupIntentsResponse200|Error|null {
        /** @var GetSetupIntentsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/setup_intents',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetSetupIntentsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostSetupIntentsBody|null $body = null,
        ?Connector $connector = null,
    ): SetupIntent|Error|null {
        /** @var SetupIntent|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/setup_intents',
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

    public static function getByIntent(
        IntentPath $path,
        ?GetSetupIntentsIntentQuery $query = null,
        ?Connector $connector = null,
    ): SetupIntent|Error|null {
        /** @var SetupIntent|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/setup_intents/{intent}',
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
            responses: [200 => SetupIntent::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByIntent(
        IntentPath $path,
        PostSetupIntentsIntentBody|null $body = null,
        ?Connector $connector = null,
    ): SetupIntent|Error|null {
        /** @var SetupIntent|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/setup_intents/{intent}',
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
