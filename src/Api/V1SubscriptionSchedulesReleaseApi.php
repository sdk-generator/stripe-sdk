<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, SubscriptionSchedule};
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Release\Post;
use \StripeSDK\Path\SchedulePath;

final class V1SubscriptionSchedulesReleaseApi extends StripeSDK
{
    public static function postBySchedule(
        SchedulePath $path,
        Post|null $body = null,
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
