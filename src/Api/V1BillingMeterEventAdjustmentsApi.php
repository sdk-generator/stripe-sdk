<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BillingMeterEventAdjustment, Error, PostBillingMeterEventAdjustmentsBody};

final class V1BillingMeterEventAdjustmentsApi extends StripeSDK
{
    public static function post(
        PostBillingMeterEventAdjustmentsBody $body,
        ?Connector $connector = null,
    ): BillingMeterEventAdjustment|Error|null {
        /** @var BillingMeterEventAdjustment|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/meter_event_adjustments',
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
            responses: [200 => BillingMeterEventAdjustment::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
