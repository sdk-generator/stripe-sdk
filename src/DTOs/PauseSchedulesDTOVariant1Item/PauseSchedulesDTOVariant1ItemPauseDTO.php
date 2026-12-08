<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PauseSchedulesDTOVariant1Item;

/**
 * pause_schedule_update_pause_params
 */
final class PauseSchedulesDTOVariant1ItemPauseDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\PauseSchedulesDTOVariant1Item\Pause\PauseAtDTO $pause_at;
    public \StripeSDK\DTOs\PauseSchedulesDTOVariant1Item\Pause\PauseSettingsDTO $settings;
}
