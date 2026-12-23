<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostRadarPaymentEvaluationsBody, RadarPaymentEvaluation};

final class V1RadarPaymentEvaluationsApi extends StripeSDK
{
    public static function post(
        PostRadarPaymentEvaluationsBody $body,
        ?Connector $connector = null,
    ): RadarPaymentEvaluation|Error|null {
        /** @var RadarPaymentEvaluation|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/radar/payment_evaluations',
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
            responses: [200 => RadarPaymentEvaluation::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
