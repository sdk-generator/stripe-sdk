<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, ExchangeRate};
use \StripeSDK\DTOs\V1\ExchangeRates\Get\Response200;
use \StripeSDK\Path\V1\ExchangeRates\ByRateId;
use \StripeSDK\Query\V1\ExchangeRates\Get;
use \StripeSDK\Query\V1\ExchangeRates\ByRateId\Get as ByRateIdGet;

final class ExchangeRatesApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/exchange_rates',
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

    public static function getByRateId(
        ByRateId $path,
        ?ByRateIdGet $query = null,
        ?Connector $connector = null,
    ): ExchangeRate|Error|null {
        /** @var ExchangeRate|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/exchange_rates/{rate_id}',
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
            responses: [200 => ExchangeRate::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
