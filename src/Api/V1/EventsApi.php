<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Event};
use \StripeSDK\DTOs\V1\Events\Get\Response200;
use \StripeSDK\Path\V1\Events\ById;
use \StripeSDK\Query\V1\Events\Get;
use \StripeSDK\Query\V1\Events\ById\Get as ByIdGet;

final class EventsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/events',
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
    ): Event|Error|null {
        /** @var Event|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/events/{id}',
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
            responses: [200 => Event::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
