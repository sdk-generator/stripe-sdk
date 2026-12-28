<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class BillingDetails extends DTO
{
    public ?Address $address;

    #[Length(max: 5000), NullableField]
    public ?string $email;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Length(max: 5000), NullableField]
    public ?string $phone;

    #[Length(max: 5000), NullableField]
    public ?string $tax_id;
}
