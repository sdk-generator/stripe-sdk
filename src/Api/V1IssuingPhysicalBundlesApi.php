<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\PhysicalBundle;
use \StripeSDK\DTOs\V1\Issuing\PhysicalBundles\Get\Response200;
use \StripeSDK\Path\PhysicalBundlePath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingPhysicalBundlesQuery};

final class V1IssuingPhysicalBundlesApi extends StripeSDK
{
    public static function get(
        ?GetIssuingPhysicalBundlesQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/physical_bundles',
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

    public static function getByPhysicalBundle(
        PhysicalBundlePath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): PhysicalBundle|Error|null {
        /** @var PhysicalBundle|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/physical_bundles/{physical_bundle}',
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
            responses: [200 => PhysicalBundle::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
