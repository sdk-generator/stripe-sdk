<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetTaxCodesResponse200, TaxCode};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuerybc123874, ExpandQuery};

final class V1TaxCodesApi extends StripeSDK
{
    public static function get(
        ?EndingBeforeExpandLimitStartingAfterQuerybc123874 $query = null,
        ?Connector $connector = null,
    ): GetTaxCodesResponse200|Error|null {
        /** @var GetTaxCodesResponse200|Error|null $result */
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
            responses: [200 => GetTaxCodesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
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
