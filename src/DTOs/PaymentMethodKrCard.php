<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Brand;

final class PaymentMethodKrCard extends DTO
{
    public ?Brand $brand;

    #[Length(max: 4), NullableField]
    public ?string $last4;
}
