<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, TaxCode};
use \StripeSDK\DTOs\V1\TaxCodes\Get\Response200;
use \StripeSDK\Path\V1\TaxCodes\ById;
use \StripeSDK\Query\V1\TaxCodes\Get;
use \StripeSDK\Query\V1\TaxCodes\ById\Get as ByIdGet;

final class TaxCodesApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax_codes',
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
    ): TaxCode|Error|null {
        /** @var TaxCode|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax_codes/{id}',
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
            responses: [200 => TaxCode::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
