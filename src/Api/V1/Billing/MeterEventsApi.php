<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Billing;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\MeterEvent;
use \StripeSDK\DTOs\V1\Billing\MeterEvents\Post;

final class MeterEventsApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): MeterEvent|Error|null {
        /** @var MeterEvent|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/meter_events',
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
            responses: [200 => MeterEvent::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
