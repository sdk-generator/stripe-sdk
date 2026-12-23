<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{EntitlementsActiveEntitlement, Error, GetEntitlementsActiveEntitlementsResponse200};
use \StripeSDK\Path\IdPath9ffd4f11;
use \StripeSDK\Query\{ExpandQuery, GetEntitlementsActiveEntitlementsQuery};

final class V1EntitlementsActiveEntitlementsApi extends StripeSDK
{
    public static function get(
        GetEntitlementsActiveEntitlementsQuery $query,
        ?Connector $connector = null,
    ): GetEntitlementsActiveEntitlementsResponse200|Error|null {
        /** @var GetEntitlementsActiveEntitlementsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/entitlements/active_entitlements',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetEntitlementsActiveEntitlementsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPath9ffd4f11 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): EntitlementsActiveEntitlement|Error|null {
        /** @var EntitlementsActiveEntitlement|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/entitlements/active_entitlements/{id}',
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
            responses: [200 => EntitlementsActiveEntitlement::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
