<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Radar;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Radar\PaymentEvaluation;
use \StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post;

final class PaymentEvaluationsApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): PaymentEvaluation|Error|null {
        /** @var PaymentEvaluation|Error|null $result */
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
            responses: [200 => PaymentEvaluation::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
