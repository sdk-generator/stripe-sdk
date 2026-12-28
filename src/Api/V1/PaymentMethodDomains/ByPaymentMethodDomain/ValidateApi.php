<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\PaymentMethodDomains\ByPaymentMethodDomain;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentMethodDomain};
use \StripeSDK\DTOs\V1\PaymentMethodDomains\ByPaymentMethodDomain\Validate\Post;
use \StripeSDK\Path\V1\PaymentMethodDomains\ByPaymentMethodDomain\Validate;

final class ValidateApi extends StripeSDK
{
    public static function postByPaymentMethodDomain(
        Validate $path,
        Post|null $body = null,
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
