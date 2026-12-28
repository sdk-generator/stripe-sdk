<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Billing;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\MeterEventAdjustment;
use \StripeSDK\DTOs\V1\Billing\MeterEventAdjustments\Post;

final class MeterEventAdjustmentsApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): MeterEventAdjustment|Error|null {
        /** @var MeterEventAdjustment|Error|null $result */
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
            responses: [200 => MeterEventAdjustment::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
