<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\PaymentMethods\ByPaymentMethod;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentMethod};
use \StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Attach\Post;
use \StripeSDK\Path\V1\PaymentMethods\ByPaymentMethod\Attach;

final class AttachApi extends StripeSDK
{
    public static function postByPaymentMethod(
        Attach $path,
        Post|null $body = null,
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
