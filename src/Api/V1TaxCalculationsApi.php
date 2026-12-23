<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTaxCalculationsBody, TaxCalculation};
use \StripeSDK\Path\CalculationPath;
use \StripeSDK\Query\ExpandQuery;

final class V1TaxCalculationsApi extends StripeSDK
{
    public static function post(
        PostTaxCalculationsBody $body,
        ?Connector $connector = null,
    ): TaxCalculation|Error|null {
        /** @var TaxCalculation|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tax/calculations',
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
            responses: [200 => TaxCalculation::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCalculation(
        CalculationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TaxCalculation|Error|null {
        /** @var TaxCalculation|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/calculations/{calculation}',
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
            responses: [200 => TaxCalculation::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
