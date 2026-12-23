<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PaymentRecord, PostPaymentRecordsIdReportPaymentAttemptInformationalBody};
use \StripeSDK\Path\IdPath88cfcd1d;

final class V1PaymentRecordsReportPaymentAttemptInformationalApi extends StripeSDK
{
    public static function postById(
        IdPath88cfcd1d $path,
        PostPaymentRecordsIdReportPaymentAttemptInformationalBody|null $body = null,
        ?Connector $connector = null,
    ): PaymentRecord|Error|null {
        /** @var PaymentRecord|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payment_records/{id}/report_payment_attempt_informational',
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
