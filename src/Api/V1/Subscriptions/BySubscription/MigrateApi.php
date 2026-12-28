<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Subscriptions\BySubscription;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Subscription};
use \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Migrate\Post;
use \StripeSDK\Path\V1\Subscriptions\BySubscription\Migrate;

final class MigrateApi extends StripeSDK
{
    public static function postBySubscription(
        Migrate $path,
        Post $body,
        ?Connector $connector = null,
    ): Subscription|Error|null {
        /** @var Subscription|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/subscriptions/{subscription}/migrate',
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
            responses: [200 => Subscription::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
