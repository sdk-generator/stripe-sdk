<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings;

/**
 * invoices_settings_specs
 */
final class SettingsInvoicesDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $default_account_tax_ids;
    public \StripeSDK\Enums\HostedPaymentMethodSaveEnum $hosted_payment_method_save;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'default_account_tax_ids' => $value === '' ? $this->default_account_tax_ids = \SDKGenerator\Runtime\Clear::Value : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->default_account_tax_ids = $list : parent::assignMember($name, $value)),
            'hosted_payment_method_save' => is_string($value) ? $this->hosted_payment_method_save = \StripeSDK\Enums\HostedPaymentMethodSaveEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
