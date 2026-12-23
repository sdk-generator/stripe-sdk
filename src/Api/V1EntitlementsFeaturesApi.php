<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    EntitlementsFeature, Error, GetEntitlementsFeaturesResponse200, PostEntitlementsFeaturesBody,
    PostEntitlementsFeaturesIdBody
};
use \StripeSDK\Path\{IdPath035188c0, IdPathb7a765a9};
use \StripeSDK\Query\{ExpandQuery, GetEntitlementsFeaturesQuery};

final class V1EntitlementsFeaturesApi extends StripeSDK
{
    public static function get(
        ?GetEntitlementsFeaturesQuery $query = null,
        ?Connector $connector = null,
    ): GetEntitlementsFeaturesResponse200|Error|null {
        /** @var GetEntitlementsFeaturesResponse200|Error|null $result */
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
            responses: [200 => GetEntitlementsFeaturesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostEntitlementsFeaturesBody $body,
        ?Connector $connector = null,
    ): EntitlementsFeature|Error|null {
        /** @var EntitlementsFeature|Error|null $result */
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
            responses: [200 => EntitlementsFeature::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPath035188c0 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): EntitlementsFeature|Error|null {
        /** @var EntitlementsFeature|Error|null $result */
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
            responses: [200 => EntitlementsFeature::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPathb7a765a9 $path,
        PostEntitlementsFeaturesIdBody|null $body = null,
        ?Connector $connector = null,
    ): EntitlementsFeature|Error|null {
        /** @var EntitlementsFeature|Error|null $result */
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
            responses: [200 => EntitlementsFeature::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
