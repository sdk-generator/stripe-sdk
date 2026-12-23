<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{CountrySpec, Error};
use \StripeSDK\DTOs\V1\CountrySpecs\Get\Response200;
use \StripeSDK\Path\CountryPath;
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1CountrySpecsApi extends StripeSDK
{
    public static function get(
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/country_specs',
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

    public static function getByCountry(
        CountryPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): CountrySpec|Error|null {
        /** @var CountrySpec|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/country_specs/{country}',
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
            responses: [200 => CountrySpec::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
