<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Entitlements;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Entitlements\ActiveEntitlement;
use \StripeSDK\DTOs\V1\Entitlements\ActiveEntitlements\Get\Response200;
use \StripeSDK\Path\V1\Entitlements\ActiveEntitlements\ById;
use \StripeSDK\Query\V1\Entitlements\ActiveEntitlements\Get;
use \StripeSDK\Query\V1\Entitlements\ActiveEntitlements\ById\Get as ByIdGet;

final class ActiveEntitlementsApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): ActiveEntitlement|Error|null {
        /** @var ActiveEntitlement|Error|null $result */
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
            responses: [200 => ActiveEntitlement::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
