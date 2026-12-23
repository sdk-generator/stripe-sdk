<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BillingMeter, Error, PostBillingMetersIdDeactivateBody};
use \StripeSDK\Path\IdPathb7a765a9;

final class V1BillingMetersDeactivateApi extends StripeSDK
{
    public static function postById(
        IdPathb7a765a9 $path,
        PostBillingMetersIdDeactivateBody|null $body = null,
        ?Connector $connector = null,
    ): BillingMeter|Error|null {
        /** @var BillingMeter|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/meters/{id}/deactivate',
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
            responses: [200 => BillingMeter::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
