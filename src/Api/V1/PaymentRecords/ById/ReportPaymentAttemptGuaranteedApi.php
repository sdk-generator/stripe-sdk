<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\PaymentRecords\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentRecord};
use \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptGuaranteed\Post;
use \StripeSDK\Path\V1\PaymentRecords\ById\ReportPaymentAttemptGuaranteed;

final class ReportPaymentAttemptGuaranteedApi extends StripeSDK
{
    public static function postById(
        ReportPaymentAttemptGuaranteed $path,
        Post $body,
        ?Connector $connector = null,
    ): PaymentRecord|Error|null {
        /** @var PaymentRecord|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_records/{id}/report_payment_attempt_guaranteed',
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
            responses: [200 => PaymentRecord::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
