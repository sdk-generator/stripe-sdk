<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostSubscriptionsSubscriptionResumeBody, Subscription};
use \StripeSDK\Path\SubscriptionPath;

final class V1SubscriptionsResumeApi extends StripeSDK
{
    public static function postBySubscription(
        SubscriptionPath $path,
        PostSubscriptionsSubscriptionResumeBody|null $body = null,
        ?Connector $connector = null,
    ): Subscription|Error|null {
        /** @var Subscription|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/subscriptions/{subscription}/resume',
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
