<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{ClimateSupplier, Error, GetClimateSuppliersResponse200};
use \StripeSDK\Path\SupplierPath;
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1ClimateSuppliersApi extends StripeSDK
{
    public static function get(
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetClimateSuppliersResponse200|Error|null {
        /** @var GetClimateSuppliersResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/climate/suppliers',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetClimateSuppliersResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySupplier(
        SupplierPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): ClimateSupplier|Error|null {
        /** @var ClimateSupplier|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/climate/suppliers/{supplier}',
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
            responses: [200 => ClimateSupplier::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
