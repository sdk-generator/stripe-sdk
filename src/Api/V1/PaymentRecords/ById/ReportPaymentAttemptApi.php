<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\PaymentRecords\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentRecord};
use \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post;
use \StripeSDK\Path\V1\PaymentRecords\ById\ReportPaymentAttempt;

final class ReportPaymentAttemptApi extends StripeSDK
{
    public static function postById(
        ReportPaymentAttempt $path,
        Post $body,
        ?Connector $connector = null,
    ): PaymentRecord|Error|null {
        /** @var PaymentRecord|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_records/{id}/report_payment_attempt',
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
