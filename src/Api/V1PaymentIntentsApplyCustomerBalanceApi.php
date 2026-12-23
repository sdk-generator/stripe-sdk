<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PaymentIntent, PostPaymentIntentsIntentApplyCustomerBalanceBody};
use \StripeSDK\Path\IntentPath;

final class V1PaymentIntentsApplyCustomerBalanceApi extends StripeSDK
{
    public static function postByIntent(
        IntentPath $path,
        PostPaymentIntentsIntentApplyCustomerBalanceBody|null $body = null,
        ?Connector $connector = null,
    ): PaymentIntent|Error|null {
        /** @var PaymentIntent|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_intents/{intent}/apply_customer_balance',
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
            responses: [200 => PaymentIntent::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
