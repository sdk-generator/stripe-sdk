<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\Alert;
use \StripeSDK\DTOs\V1\Billing\Alerts\ById\Deactivate\Post;
use \StripeSDK\Path\IdPathb7a765a9;

final class V1BillingAlertsDeactivateApi extends StripeSDK
{
    public static function postById(
        IdPathb7a765a9 $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Alert|Error|null {
        /** @var Alert|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/alerts/{id}/deactivate',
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
            responses: [200 => Alert::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
