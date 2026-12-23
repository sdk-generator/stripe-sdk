<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostSubscriptionSchedulesScheduleReleaseBody, SubscriptionSchedule};
use \StripeSDK\Path\SchedulePath;

final class V1SubscriptionSchedulesReleaseApi extends StripeSDK
{
    public static function postBySchedule(
        SchedulePath $path,
        PostSubscriptionSchedulesScheduleReleaseBody|null $body = null,
        ?Connector $connector = null,
    ): SubscriptionSchedule|Error|null {
        /** @var SubscriptionSchedule|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/subscription_schedules/{schedule}/release',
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
