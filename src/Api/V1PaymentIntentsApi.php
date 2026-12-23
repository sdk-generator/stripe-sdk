<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetPaymentIntentsResponse200, PaymentIntent, PostPaymentIntentsBody, PostPaymentIntentsIntentBody
};
use \StripeSDK\Path\IntentPath;
use \StripeSDK\Query\{GetPaymentIntentsIntentQuery, GetPaymentIntentsQuery};

final class V1PaymentIntentsApi extends StripeSDK
{
    public static function get(
        ?GetPaymentIntentsQuery $query = null,
        ?Connector $connector = null,
    ): GetPaymentIntentsResponse200|Error|null {
        /** @var GetPaymentIntentsResponse200|Error|null $result */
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
            responses: [200 => GetPaymentIntentsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostPaymentIntentsBody $body,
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
        PostPaymentIntentsIntentBody|null $body = null,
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
