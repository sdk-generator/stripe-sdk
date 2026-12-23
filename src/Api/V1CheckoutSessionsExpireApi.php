<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{CheckoutSession, Error, PostCheckoutSessionsSessionExpireBody};
use \StripeSDK\Path\SessionPath1ca558d2;

final class V1CheckoutSessionsExpireApi extends StripeSDK
{
    public static function postBySession(
        SessionPath1ca558d2 $path,
        PostCheckoutSessionsSessionExpireBody|null $body = null,
        ?Connector $connector = null,
    ): CheckoutSession|Error|null {
        /** @var CheckoutSession|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/checkout/sessions/{session}/expire',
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
            responses: [200 => CheckoutSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
