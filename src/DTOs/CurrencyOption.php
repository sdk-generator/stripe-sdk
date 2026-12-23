<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CurrencyOptionTiers;
use \StripeSDK\Enums\CurrencyOptionTaxBehavior;

final class CurrencyOption extends DTO
{
    public ?CustomUnitAmount $custom_unit_amount;

    public ?CurrencyOptionTaxBehavior $tax_behavior;

    public CurrencyOptionTiers $tiers;

    public ?int $unit_amount;

    public ?string $unit_amount_decimal;
}
