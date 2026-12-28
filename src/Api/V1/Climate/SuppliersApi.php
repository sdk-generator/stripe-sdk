<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Climate;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Climate\Supplier;
use \StripeSDK\DTOs\V1\Climate\Suppliers\Get\Response200;
use \StripeSDK\Path\V1\Climate\Suppliers\BySupplier;
use \StripeSDK\Query\V1\Climate\Suppliers\Get;
use \StripeSDK\Query\V1\Climate\Suppliers\BySupplier\Get as BySupplierGet;

final class SuppliersApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySupplier(
        BySupplier $path,
        ?BySupplierGet $query = null,
        ?Connector $connector = null,
    ): Supplier|Error|null {
        /** @var Supplier|Error|null $result */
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
            responses: [200 => Supplier::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
