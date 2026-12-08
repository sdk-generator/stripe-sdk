<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\CurrencyOptionsDTOVariant1Value;

/**
 * currency_option
 */
final class DTOVariant1ValueDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\CurrencyOptionsDTOVariant1Value\UnitAmountDTO $custom_unit_amount;
    public \StripeSDK\Enums\CurrencyOptionsDTOVariant1Value\TaxBehaviorEnum $tax_behavior;
    public \StripeSDK\Collections\CurrencyOptionsDTOVariant1Value\CurrencyOptionsDTOVariant1ValueTiersCollection $tiers;
    public int $unit_amount;
    /**
     * Format: decimal
     */
    public string $unit_amount_decimal;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'tax_behavior' => is_string($value) ? $this->tax_behavior = \StripeSDK\Enums\CurrencyOptionsDTOVariant1Value\TaxBehaviorEnum::from($value) : parent::assignMember($name, $value),
            'unit_amount' => is_int($value) ? $this->unit_amount = $value : parent::assignMember($name, $value),
            'unit_amount_decimal' => is_string($value) ? $this->unit_amount_decimal = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
