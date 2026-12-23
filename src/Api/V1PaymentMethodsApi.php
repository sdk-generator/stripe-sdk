<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentMethod};
use \StripeSDK\DTOs\V1\PaymentMethods\Post;
use \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post as Post2;
use \StripeSDK\DTOs\V1\PaymentMethods\Get\Response200;
use \StripeSDK\Path\PaymentMethodPath;
use \StripeSDK\Query\{ExpandQuery, GetPaymentMethodsQuery};

final class V1PaymentMethodsApi extends StripeSDK
{
    public static function get(
        ?GetPaymentMethodsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_methods',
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
        Post|null $body = null,
        ?Connector $connector = null,
    ): PaymentMethod|Error|null {
        /** @var PaymentMethod|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_methods',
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
            responses: [200 => PaymentMethod::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByPaymentMethod(
        PaymentMethodPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): PaymentMethod|Error|null {
        /** @var PaymentMethod|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_methods/{payment_method}',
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
            responses: [200 => PaymentMethod::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByPaymentMethod(
        PaymentMethodPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): PaymentMethod|Error|null {
        /** @var PaymentMethod|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_methods/{payment_method}',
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
            responses: [200 => PaymentMethod::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
