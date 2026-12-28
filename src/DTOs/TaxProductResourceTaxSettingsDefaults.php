<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CustomerTaxProvider, TaxProductResourceTaxSettingsDefaultsTaxBehavior};

final class TaxProductResourceTaxSettingsDefaults extends DTO
{
    #[Required]
    public CustomerTaxProvider $provider;

    public ?TaxProductResourceTaxSettingsDefaultsTaxBehavior $tax_behavior;

    #[Length(max: 5000), NullableField]
    public ?string $tax_code;
}
