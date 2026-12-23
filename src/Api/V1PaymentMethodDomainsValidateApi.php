<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PaymentMethodDomain, PostPaymentMethodDomainsPaymentMethodDomainValidateBody};
use \StripeSDK\Path\PaymentMethodDomainPath;

final class V1PaymentMethodDomainsValidateApi extends StripeSDK
{
    public static function postByPaymentMethodDomain(
        PaymentMethodDomainPath $path,
        PostPaymentMethodDomainsPaymentMethodDomainValidateBody|null $body = null,
        ?Connector $connector = null,
    ): PaymentMethodDomain|Error|null {
        /** @var PaymentMethodDomain|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_method_domains/{payment_method_domain}/validate',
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
