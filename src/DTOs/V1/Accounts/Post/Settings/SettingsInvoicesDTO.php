<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Settings;

/**
 * invoices_settings_specs_create
 */
final class SettingsInvoicesDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\V1\Accounts\Post\Settings\Invoices\MethodSaveEnum $hosted_payment_method_save;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'hosted_payment_method_save' => is_string($value) ? $this->hosted_payment_method_save = \StripeSDK\Enums\V1\Accounts\Post\Settings\Invoices\MethodSaveEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
