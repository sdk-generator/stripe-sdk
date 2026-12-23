<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BillingMeterEvent, Error, PostBillingMeterEventsBody};

final class V1BillingMeterEventsApi extends StripeSDK
{
    public static function post(
        PostBillingMeterEventsBody $body,
        ?Connector $connector = null,
    ): BillingMeterEvent|Error|null {
        /** @var BillingMeterEvent|Error|null $result */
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
            responses: [200 => BillingMeterEvent::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
