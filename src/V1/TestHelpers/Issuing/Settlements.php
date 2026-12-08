<?php

declare(strict_types=1);

namespace StripeSDK\V1\TestHelpers\Issuing;

final class Settlements extends \StripeSDK\StripeAPISDK
{
    /** POST /v1/test_helpers/issuing/settlements [operationId: PostTestHelpersIssuingSettlements] */
    /**
     * Create a test-mode settlement
     *
     * <p>Allows the user to create an Issuing settlement.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\TestHelpers\Issuing\Settlements\Post $body): \StripeSDK\DTOs\Issuing\Settlement|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\TestHelpers\Issuing\Settlements::class)->post($body);
    }
}
