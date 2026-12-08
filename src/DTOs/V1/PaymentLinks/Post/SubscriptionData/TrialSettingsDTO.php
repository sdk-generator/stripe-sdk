<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\SubscriptionData;

/**
 * trial_settings_config
 */
final class TrialSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'end_behavior',
    ];

    public \StripeSDK\DTOs\V1\PaymentLinks\Post\SubscriptionData\TrialSettings\EndBehaviorDTO $end_behavior;
}
