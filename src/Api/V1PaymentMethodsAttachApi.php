<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PaymentMethod, PostPaymentMethodsPaymentMethodAttachBody};
use \StripeSDK\Path\PaymentMethodPath;

final class V1PaymentMethodsAttachApi extends StripeSDK
{
    public static function postByPaymentMethod(
        PaymentMethodPath $path,
        PostPaymentMethodsPaymentMethodAttachBody|null $body = null,
        ?Connector $connector = null,
    ): PaymentMethod|Error|null {
        /** @var PaymentMethod|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_methods/{payment_method}/attach',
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
