<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Tax;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Tax\Settings;
use \StripeSDK\DTOs\V1\Tax\Settings\Post;
use \StripeSDK\Query\V1\Tax\Settings\Get;

final class SettingsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Settings|Error|null {
        /** @var Settings|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/settings',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Settings::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): Settings|Error|null {
        /** @var Settings|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tax/settings',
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
            responses: [200 => Settings::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
