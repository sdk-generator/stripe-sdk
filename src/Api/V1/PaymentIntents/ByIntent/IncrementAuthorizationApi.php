<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\PaymentIntents\ByIntent;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentIntent};
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post;
use \StripeSDK\Path\V1\PaymentIntents\ByIntent\IncrementAuthorization;

final class IncrementAuthorizationApi extends StripeSDK
{
    public static function postByIntent(
        IncrementAuthorization $path,
        Post $body,
        ?Connector $connector = null,
    ): PaymentIntent|Error|null {
        /** @var PaymentIntent|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_intents/{intent}/increment_authorization',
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
            responses: [200 => PaymentIntent::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
