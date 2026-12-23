<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{AppsSecret, Error, GetAppsSecretsResponse200, PostAppsSecretsBody};
use \StripeSDK\Query\GetAppsSecretsQuery;

final class V1AppsSecretsApi extends StripeSDK
{
    public static function get(
        GetAppsSecretsQuery $query,
        ?Connector $connector = null,
    ): GetAppsSecretsResponse200|Error|null {
        /** @var GetAppsSecretsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/apps/secrets',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetAppsSecretsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostAppsSecretsBody $body,
        ?Connector $connector = null,
    ): AppsSecret|Error|null {
        /** @var AppsSecret|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/apps/secrets',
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
            responses: [200 => AppsSecret::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
