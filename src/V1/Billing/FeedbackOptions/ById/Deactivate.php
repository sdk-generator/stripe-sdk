<?php

declare(strict_types=1);

namespace StripeSDK\V1\Billing\FeedbackOptions\ById;

final class Deactivate extends \StripeSDK\StripeAPISDK
{
    /** POST /v1/billing/feedback_options/{id}/deactivate [operationId: PostBillingFeedbackOptionsIdDeactivate] */
    /**
     * Deactivate a feedback option
     *
     * <p>Deactivates a feedback option. Deactivated feedback options cannot be used in portal configurations.</p>
     */
    public static function post(string $id, \StripeSDK\Bodies\Form\V1\Billing\FeedbackOptions\ById\Deactivate\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Billing\FeedbackOption|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Billing\FeedbackOptions\ById\Deactivate::class)->post($id, $body);
    }
}
