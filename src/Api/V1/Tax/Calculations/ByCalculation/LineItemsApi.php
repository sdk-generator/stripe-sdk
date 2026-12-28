<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Tax\Calculations\ByCalculation;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\V1\Tax\Calculations\ByCalculation\LineItems\Get\Response200;
use \StripeSDK\Path\V1\Tax\Calculations\ByCalculation\LineItems;
use \StripeSDK\Query\V1\Tax\Calculations\ByCalculation\LineItems\Get;

final class LineItemsApi extends StripeSDK
{
    public static function getByCalculation(
        LineItems $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
