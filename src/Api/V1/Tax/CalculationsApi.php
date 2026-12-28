<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Tax;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Tax\Calculation;
use \StripeSDK\DTOs\V1\Tax\Calculations\Post;
use \StripeSDK\Path\V1\Tax\Calculations\ByCalculation;
use \StripeSDK\Query\V1\Tax\Calculations\ByCalculation\Get;

final class CalculationsApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Calculation|Error|null {
        /** @var Calculation|Error|null $result */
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
            responses: [200 => Calculation::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCalculation(
        ByCalculation $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Calculation|Error|null {
        /** @var Calculation|Error|null $result */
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
            responses: [200 => Calculation::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
