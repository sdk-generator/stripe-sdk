<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetPaymentMethodDomainsResponse200, PaymentMethodDomain, PostPaymentMethodDomainsBody,
    PostPaymentMethodDomainsPaymentMethodDomainBody
};
use \StripeSDK\Path\PaymentMethodDomainPath;
use \StripeSDK\Query\{ExpandQuery, GetPaymentMethodDomainsQuery};

final class V1PaymentMethodDomainsApi extends StripeSDK
{
    public static function get(
        ?GetPaymentMethodDomainsQuery $query = null,
        ?Connector $connector = null,
    ): GetPaymentMethodDomainsResponse200|Error|null {
        /** @var GetPaymentMethodDomainsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_method_domains',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetPaymentMethodDomainsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostPaymentMethodDomainsBody $body,
        ?Connector $connector = null,
    ): PaymentMethodDomain|Error|null {
        /** @var PaymentMethodDomain|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_method_domains',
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
            responses: [200 => PaymentMethodDomain::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByPaymentMethodDomain(
        PaymentMethodDomainPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): PaymentMethodDomain|Error|null {
        /** @var PaymentMethodDomain|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_method_domains/{payment_method_domain}',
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
            responses: [200 => PaymentMethodDomain::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByPaymentMethodDomain(
        PaymentMethodDomainPath $path,
        PostPaymentMethodDomainsPaymentMethodDomainBody|null $body = null,
        ?Connector $connector = null,
    ): PaymentMethodDomain|Error|null {
        /** @var PaymentMethodDomain|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_method_domains/{payment_method_domain}',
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
            responses: [200 => PaymentMethodDomain::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
