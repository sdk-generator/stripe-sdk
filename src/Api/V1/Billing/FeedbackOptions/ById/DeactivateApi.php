<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Billing\FeedbackOptions\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\FeedbackOption;
use \StripeSDK\DTOs\V1\Billing\FeedbackOptions\ById\Deactivate\Post;
use \StripeSDK\Path\V1\Billing\FeedbackOptions\ById\Deactivate;

final class DeactivateApi extends StripeSDK
{
    public static function postById(
        Deactivate $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): FeedbackOption|Error|null {
        /** @var FeedbackOption|Error|null $result */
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
            responses: [200 => FeedbackOption::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
