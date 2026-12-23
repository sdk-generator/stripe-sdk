<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BillingPortalSession, Error, PostBillingPortalSessionsBody};

final class V1BillingPortalSessionsApi extends StripeSDK
{
    public static function post(
        PostBillingPortalSessionsBody|null $body = null,
        ?Connector $connector = null,
    ): BillingPortalSession|Error|null {
        /** @var BillingPortalSession|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing_portal/sessions',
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
            responses: [200 => BillingPortalSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
