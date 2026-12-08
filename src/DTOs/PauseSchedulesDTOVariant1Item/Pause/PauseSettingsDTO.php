<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PauseSchedulesDTOVariant1Item\Pause;

/**
 * pause_settings_params
 */
final class PauseSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\PauseSchedulesDTOVariant1Item\Pause\Settings\BillForDTO $bill_for;
    public \StripeSDK\Enums\PauseSchedulesDTOVariant1Item\Pause\Settings\InvoicingBehaviorEnum $invoicing_behavior;
    public \StripeSDK\Enums\PauseSchedulesDTOVariant1Item\Pause\Settings\SettingsTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'invoicing_behavior' => is_string($value) ? $this->invoicing_behavior = \StripeSDK\Enums\PauseSchedulesDTOVariant1Item\Pause\Settings\InvoicingBehaviorEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\PauseSchedulesDTOVariant1Item\Pause\Settings\SettingsTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
