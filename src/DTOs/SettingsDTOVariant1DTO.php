<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * trial_settings_config
 */
final class SettingsDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'end_behavior',
    ];

    public \StripeSDK\DTOs\TrialSettingsDTOVariant1\EndBehaviorDTO $end_behavior;
}
