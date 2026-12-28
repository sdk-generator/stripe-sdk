<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentMethodDomain};
use \StripeSDK\DTOs\V1\PaymentMethodDomains\Post;
use \StripeSDK\DTOs\V1\PaymentMethodDomains\ByPaymentMethodDomain\Post as ByPaymentMethodDomainPost;
use \StripeSDK\DTOs\V1\PaymentMethodDomains\Get\Response200;
use \StripeSDK\Path\V1\PaymentMethodDomains\ByPaymentMethodDomain;
use \StripeSDK\Query\V1\PaymentMethodDomains\Get;
use \StripeSDK\Query\V1\PaymentMethodDomains\ByPaymentMethodDomain\Get as ByPaymentMethodDomainGet;

final class PaymentMethodDomainsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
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
        ByPaymentMethodDomain $path,
        ?ByPaymentMethodDomainGet $query = null,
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
        ByPaymentMethodDomain $path,
        ByPaymentMethodDomainPost|null $body = null,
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
