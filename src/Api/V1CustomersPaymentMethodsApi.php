<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetCustomersCustomerPaymentMethodsResponse200, PaymentMethod};
use \StripeSDK\Path\{CustomerPath, CustomerPaymentMethodPath};
use \StripeSDK\Query\{ExpandQuery, GetCustomersCustomerPaymentMethodsQuery};

final class V1CustomersPaymentMethodsApi extends StripeSDK
{
    public static function getByCustomer(
        CustomerPath $path,
        ?GetCustomersCustomerPaymentMethodsQuery $query = null,
        ?Connector $connector = null,
    ): GetCustomersCustomerPaymentMethodsResponse200|Error|null {
        /** @var GetCustomersCustomerPaymentMethodsResponse200|Error|null $result */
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
            responses: [200 => GetCustomersCustomerPaymentMethodsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCustomerAndPaymentMethod(
        CustomerPaymentMethodPath $path,
        ?ExpandQuery $query = null,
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
