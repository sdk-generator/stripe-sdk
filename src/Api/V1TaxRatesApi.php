<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, TaxRate};
use \StripeSDK\DTOs\V1\TaxRates\Post;
use \StripeSDK\DTOs\V1\TaxRates\ByTaxRate\Post as Post2;
use \StripeSDK\DTOs\V1\TaxRates\Get\Response200;
use \StripeSDK\Path\TaxRatePath;
use \StripeSDK\Query\{ExpandQuery, GetTaxRatesQuery};

final class V1TaxRatesApi extends StripeSDK
{
    public static function get(
        ?GetTaxRatesQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax_rates',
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

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): TaxRate|Error|null {
        /** @var TaxRate|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tax_rates',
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
            responses: [200 => TaxRate::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByTaxRate(
        TaxRatePath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TaxRate|Error|null {
        /** @var TaxRate|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax_rates/{tax_rate}',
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
            responses: [200 => TaxRate::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByTaxRate(
        TaxRatePath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): TaxRate|Error|null {
        /** @var TaxRate|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tax_rates/{tax_rate}',
            path: $path,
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
            responses: [200 => TaxRate::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
