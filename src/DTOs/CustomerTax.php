<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AutomaticTax, Provider};

final class CustomerTax extends DTO
{
    #[Required]
    public AutomaticTax $automatic_tax;

    #[Length(max: 5000), NullableField]
    public ?string $ip_address;

    public ?CustomerTaxLocation $location;

    #[Required]
    public Provider $provider;
}
