<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsCardDTO6Variant1;

/**
 * installments_param
 */
final class OptionsCardDTO6Variant1InstallmentsDTO extends \SDKGenerator\Runtime\DTO
{
    public bool $enabled;
    public \StripeSDK\DTOs\OptionsCardDTO6Variant1\Installments\InstallmentsPlanDTO $plan;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
