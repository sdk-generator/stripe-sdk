<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentIntent};
use \StripeSDK\DTOs\V1\PaymentIntents\Post;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post as Post2;
use \StripeSDK\DTOs\V1\PaymentIntents\Get\Response200;
use \StripeSDK\Path\IntentPath;
use \StripeSDK\Query\{GetPaymentIntentsIntentQuery, GetPaymentIntentsQuery};

final class V1PaymentIntentsApi extends StripeSDK
{
    public static function get(
        ?GetPaymentIntentsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_intents',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): PaymentIntent|Error|null {
        /** @var PaymentIntent|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_intents',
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

    public static function getByIntent(
        IntentPath $path,
        ?GetPaymentIntentsIntentQuery $query = null,
        ?Connector $connector = null,
    ): PaymentIntent|Error|null {
        /** @var PaymentIntent|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_intents/{intent}',
            path: $path,
            query: $query,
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

    public static function postByIntent(
        IntentPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): PaymentIntent|Error|null {
        /** @var PaymentIntent|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_intents/{intent}',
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
