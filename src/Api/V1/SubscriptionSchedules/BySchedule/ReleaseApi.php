<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\SubscriptionSchedules\BySchedule;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, SubscriptionSchedule};
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Release\Post;
use \StripeSDK\Path\V1\SubscriptionSchedules\BySchedule\Release;

final class ReleaseApi extends StripeSDK
{
    public static function postBySchedule(
        Release $path,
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
