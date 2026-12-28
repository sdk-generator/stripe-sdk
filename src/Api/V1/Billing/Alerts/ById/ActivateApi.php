<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Billing\Alerts\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\Alert;
use \StripeSDK\DTOs\V1\Billing\Alerts\ById\Activate\Post;
use \StripeSDK\Path\V1\Billing\Alerts\ById\Activate;

final class ActivateApi extends StripeSDK
{
    public static function postById(
        Activate $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Alert|Error|null {
        /** @var Alert|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/alerts/{id}/activate',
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
