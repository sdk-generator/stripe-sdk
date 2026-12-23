<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, Event, GetEventsResponse200};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetEventsQuery};

final class V1EventsApi extends StripeSDK
{
    public static function get(
        ?GetEventsQuery $query = null,
        ?Connector $connector = null,
    ): GetEventsResponse200|Error|null {
        /** @var GetEventsResponse200|Error|null $result */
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
            responses: [200 => GetEventsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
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
