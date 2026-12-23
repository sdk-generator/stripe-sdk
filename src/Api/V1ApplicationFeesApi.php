<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{ApplicationFee, Error, GetApplicationFeesResponse200};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetApplicationFeesQuery};

final class V1ApplicationFeesApi extends StripeSDK
{
    public static function get(
        ?GetApplicationFeesQuery $query = null,
        ?Connector $connector = null,
    ): GetApplicationFeesResponse200|Error|null {
        /** @var GetApplicationFeesResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/application_fees',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetApplicationFeesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): ApplicationFee|Error|null {
        /** @var ApplicationFee|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/application_fees/{id}',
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
            responses: [200 => ApplicationFee::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
