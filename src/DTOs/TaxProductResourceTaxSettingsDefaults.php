<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Provider, TaxBehavior3};

final class TaxProductResourceTaxSettingsDefaults extends DTO
{
    #[Required]
    public Provider $provider;

    public ?TaxBehavior3 $tax_behavior;

    #[Length(max: 5000), NullableField]
    public ?string $tax_code;
}
