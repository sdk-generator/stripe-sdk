<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetSubscriptionSchedulesResponse200, PostSubscriptionSchedulesBody, PostSubscriptionSchedulesScheduleBody,
    SubscriptionSchedule
};
use \StripeSDK\Path\SchedulePath;
use \StripeSDK\Query\{ExpandQuery, GetSubscriptionSchedulesQuery};

final class V1SubscriptionSchedulesApi extends StripeSDK
{
    public static function get(
        ?GetSubscriptionSchedulesQuery $query = null,
        ?Connector $connector = null,
    ): GetSubscriptionSchedulesResponse200|Error|null {
        /** @var GetSubscriptionSchedulesResponse200|Error|null $result */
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
            responses: [200 => GetSubscriptionSchedulesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostSubscriptionSchedulesBody|null $body = null,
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
        SchedulePath $path,
        ?ExpandQuery $query = null,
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
        SchedulePath $path,
        PostSubscriptionSchedulesScheduleBody|null $body = null,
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
