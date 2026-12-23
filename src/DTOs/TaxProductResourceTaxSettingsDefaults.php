<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{TaxProductResourceTaxSettingsDefaultsProvider, TaxProductResourceTaxSettingsDefaultsTaxBehavior};

final class TaxProductResourceTaxSettingsDefaults extends DTO
{
    #[Required]
    public TaxProductResourceTaxSettingsDefaultsProvider $provider;

    public ?TaxProductResourceTaxSettingsDefaultsTaxBehavior $tax_behavior;

    #[Length(max: 5000), NullableField]
    public ?string $tax_code;
}
