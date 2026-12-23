<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PaymentRecord, PostPaymentRecordsIdReportPaymentAttemptCanceledBody};
use \StripeSDK\Path\IdPath88cfcd1d;

final class V1PaymentRecordsReportPaymentAttemptCanceledApi extends StripeSDK
{
    public static function postById(
        IdPath88cfcd1d $path,
        PostPaymentRecordsIdReportPaymentAttemptCanceledBody $body,
        ?Connector $connector = null,
    ): PaymentRecord|Error|null {
        /** @var PaymentRecord|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_records/{id}/report_payment_attempt_canceled',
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
