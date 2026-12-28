<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Customers\ByCustomer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentMethod};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\PaymentMethods\Get\Response200;
use \StripeSDK\Path\V1\Customers\ByCustomer\PaymentMethods;
use \StripeSDK\Path\V1\Customers\ByCustomer\PaymentMethods\ByPaymentMethod;
use \StripeSDK\Query\V1\Customers\ByCustomer\PaymentMethods\Get;
use \StripeSDK\Query\V1\Customers\ByCustomer\PaymentMethods\ByPaymentMethod\Get as ByPaymentMethodGet;

final class PaymentMethodsApi extends StripeSDK
{
    public static function getByCustomer(
        PaymentMethods $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/payment_methods',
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCustomerAndPaymentMethod(
        ByPaymentMethod $path,
        ?ByPaymentMethodGet $query = null,
        ?Connector $connector = null,
    ): PaymentMethod|Error|null {
        /** @var PaymentMethod|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/payment_methods/{payment_method}',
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
}
