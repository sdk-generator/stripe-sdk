<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{ApplicationFee, Error};
use \StripeSDK\DTOs\V1\ApplicationFees\Get\Response200;
use \StripeSDK\Path\V1\ApplicationFees\ById;
use \StripeSDK\Query\V1\ApplicationFees\Get;
use \StripeSDK\Query\V1\ApplicationFees\ById\Get as ByIdGet;

final class ApplicationFeesApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        ById $path,
        ?ByIdGet $query = null,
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
