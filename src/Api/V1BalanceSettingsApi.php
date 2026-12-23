<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{BalanceSettings, Error};
use \StripeSDK\DTOs\V1\BalanceSettings\Post;
use \StripeSDK\Query\ExpandQuery;

final class V1BalanceSettingsApi extends StripeSDK
{
    public static function get(
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): BalanceSettings|Error|null {
        /** @var BalanceSettings|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/balance_settings',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => BalanceSettings::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): BalanceSettings|Error|null {
        /** @var BalanceSettings|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/balance_settings',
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
            responses: [200 => BalanceSettings::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
