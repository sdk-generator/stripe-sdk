<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post;

/**
 * trial_settings_config
 *
 * Settings related to subscription trials.
 */
final class TrialSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'end_behavior',
    ];

    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\TrialSettings\EndBehaviorDTO $end_behavior;
}
