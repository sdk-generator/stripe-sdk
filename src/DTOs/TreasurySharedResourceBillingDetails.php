<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class TreasurySharedResourceBillingDetails extends DTO
{
    #[Required]
    public Address $address;

    #[Length(max: 5000), NullableField]
    public ?string $email;

    #[Length(max: 5000), NullableField]
    public ?string $name;
}
