<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetTaxCalculationsCalculationLineItemsResponse200};
use \StripeSDK\Path\CalculationPath;
use \StripeSDK\Query\EndingBeforeExpandLimitStartingAfterQueryda523e12;

final class V1TaxCalculationsLineItemsApi extends StripeSDK
{
    public static function getByCalculation(
        CalculationPath $path,
        ?EndingBeforeExpandLimitStartingAfterQueryda523e12 $query = null,
        ?Connector $connector = null,
    ): GetTaxCalculationsCalculationLineItemsResponse200|Error|null {
        /** @var GetTaxCalculationsCalculationLineItemsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/calculations/{calculation}/line_items',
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
            responses: [200 => GetTaxCalculationsCalculationLineItemsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
