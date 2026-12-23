<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BillingFeedbackOption, Error, PostBillingFeedbackOptionsIdDeactivateBody};
use \StripeSDK\Path\IdPath90ed4c3b;

final class V1BillingFeedbackOptionsDeactivateApi extends StripeSDK
{
    public static function postById(
        IdPath90ed4c3b $path,
        PostBillingFeedbackOptionsIdDeactivateBody|null $body = null,
        ?Connector $connector = null,
    ): BillingFeedbackOption|Error|null {
        /** @var BillingFeedbackOption|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/feedback_options/{id}/deactivate',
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
            responses: [200 => BillingFeedbackOption::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
