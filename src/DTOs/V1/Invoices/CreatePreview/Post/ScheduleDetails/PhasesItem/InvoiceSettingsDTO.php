<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem;

/**
 * invoice_settings
 */
final class InvoiceSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\StringMaxLength5000Array|\SDKGenerator\Runtime\Clear $account_tax_ids;
    public int $days_until_due;
    public \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\PhasesItem\InvoiceSettings\SettingsIssuerDTO $issuer;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'account_tax_ids' => $value === '' ? $this->account_tax_ids = \SDKGenerator\Runtime\Clear::Value : (($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->account_tax_ids = $list : parent::assignMember($name, $value)),
            'days_until_due' => is_int($value) ? $this->days_until_due = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
