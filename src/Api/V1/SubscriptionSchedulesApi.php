<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, SubscriptionSchedule};
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post as BySchedulePost;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Get\Response200;
use \StripeSDK\Path\V1\SubscriptionSchedules\BySchedule;
use \StripeSDK\Query\V1\SubscriptionSchedules\Get;
use \StripeSDK\Query\V1\SubscriptionSchedules\BySchedule\Get as ByScheduleGet;

final class SubscriptionSchedulesApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/subscription_schedules',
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
        Post|null $body = null,
        ?Connector $connector = null,
    ): SubscriptionSchedule|Error|null {
        /** @var SubscriptionSchedule|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/subscription_schedules',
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
            responses: [200 => SubscriptionSchedule::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySchedule(
        BySchedule $path,
        ?ByScheduleGet $query = null,
        ?Connector $connector = null,
    ): SubscriptionSchedule|Error|null {
        /** @var SubscriptionSchedule|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/subscription_schedules/{schedule}',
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
            responses: [200 => SubscriptionSchedule::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postBySchedule(
        BySchedule $path,
        BySchedulePost|null $body = null,
        ?Connector $connector = null,
    ): SubscriptionSchedule|Error|null {
        /** @var SubscriptionSchedule|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/subscription_schedules/{schedule}',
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
            responses: [200 => SubscriptionSchedule::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
