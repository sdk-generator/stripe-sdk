<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetIssuingPhysicalBundlesResponse200, IssuingPhysicalBundle};
use \StripeSDK\Path\PhysicalBundlePath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingPhysicalBundlesQuery};

final class V1IssuingPhysicalBundlesApi extends StripeSDK
{
    public static function get(
        ?GetIssuingPhysicalBundlesQuery $query = null,
        ?Connector $connector = null,
    ): GetIssuingPhysicalBundlesResponse200|Error|null {
        /** @var GetIssuingPhysicalBundlesResponse200|Error|null $result */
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
            responses: [200 => GetIssuingPhysicalBundlesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByPhysicalBundle(
        PhysicalBundlePath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): IssuingPhysicalBundle|Error|null {
        /** @var IssuingPhysicalBundle|Error|null $result */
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
            responses: [200 => IssuingPhysicalBundle::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
