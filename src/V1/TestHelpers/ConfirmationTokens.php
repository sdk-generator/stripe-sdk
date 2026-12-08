<?php

declare(strict_types=1);

namespace StripeSDK\V1\TestHelpers;

final class ConfirmationTokens extends \StripeSDK\StripeAPISDK
{
    /** POST /v1/test_helpers/confirmation_tokens [operationId: PostTestHelpersConfirmationTokens] */
    /**
     * Create a test Confirmation Token
     *
     * <p>Creates a test mode Confirmation Token server side for your integration tests.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\TestHelpers\ConfirmationTokens\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\ConfirmationToken|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\TestHelpers\ConfirmationTokens::class)->post($body);
    }
}
