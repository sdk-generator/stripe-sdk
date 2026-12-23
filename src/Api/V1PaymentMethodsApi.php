<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetPaymentMethodsResponse200, PaymentMethod, PostPaymentMethodsBody, PostPaymentMethodsPaymentMethodBody
};
use \StripeSDK\Path\PaymentMethodPath;
use \StripeSDK\Query\{ExpandQuery, GetPaymentMethodsQuery};

final class V1PaymentMethodsApi extends StripeSDK
{
    public static function get(
        ?GetPaymentMethodsQuery $query = null,
        ?Connector $connector = null,
    ): GetPaymentMethodsResponse200|Error|null {
        /** @var GetPaymentMethodsResponse200|Error|null $result */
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
            responses: [200 => GetPaymentMethodsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostPaymentMethodsBody|null $body = null,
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
        PostPaymentMethodsPaymentMethodBody|null $body = null,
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
