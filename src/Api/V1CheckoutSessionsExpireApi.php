<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Checkout\Session;
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Expire\Post;
use \StripeSDK\Path\SessionPath1ca558d2;

final class V1CheckoutSessionsExpireApi extends StripeSDK
{
    public static function postBySession(
        SessionPath1ca558d2 $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Session|Error|null {
        /** @var Session|Error|null $result */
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
            responses: [200 => Session::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
