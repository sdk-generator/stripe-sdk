<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Entitlements\Feature;
use \StripeSDK\DTOs\V1\Entitlements\Features\Post;
use \StripeSDK\DTOs\V1\Entitlements\Features\ById\Post as Post2;
use \StripeSDK\DTOs\V1\Entitlements\Features\Get\Response200;
use \StripeSDK\Path\{IdPath035188c0, IdPathb7a765a9};
use \StripeSDK\Query\{ExpandQuery, GetEntitlementsFeaturesQuery};

final class V1EntitlementsFeaturesApi extends StripeSDK
{
    public static function get(
        ?GetEntitlementsFeaturesQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/entitlements/features',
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
        Post $body,
        ?Connector $connector = null,
    ): Feature|Error|null {
        /** @var Feature|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/entitlements/features',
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
            responses: [200 => Feature::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPath035188c0 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Feature|Error|null {
        /** @var Feature|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/entitlements/features/{id}',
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
            responses: [200 => Feature::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPathb7a765a9 $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Feature|Error|null {
        /** @var Feature|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/entitlements/features/{id}',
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
            responses: [200 => Feature::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
