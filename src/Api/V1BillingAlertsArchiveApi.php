<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BillingAlert, Error, PostBillingAlertsIdArchiveBody};
use \StripeSDK\Path\IdPathb7a765a9;

final class V1BillingAlertsArchiveApi extends StripeSDK
{
    public static function postById(
        IdPathb7a765a9 $path,
        PostBillingAlertsIdArchiveBody|null $body = null,
        ?Connector $connector = null,
    ): BillingAlert|Error|null {
        /** @var BillingAlert|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/alerts/{id}/archive',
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
            responses: [200 => BillingAlert::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
