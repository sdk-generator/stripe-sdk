<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, SetupIntent};
use \StripeSDK\DTOs\V1\SetupIntents\Post;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post as Post2;
use \StripeSDK\DTOs\V1\SetupIntents\Get\Response200;
use \StripeSDK\Path\IntentPath;
use \StripeSDK\Query\{GetSetupIntentsIntentQuery, GetSetupIntentsQuery};

final class V1SetupIntentsApi extends StripeSDK
{
    public static function get(
        ?GetSetupIntentsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post|null $body = null,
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
        Post2|null $body = null,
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
