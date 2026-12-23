<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodKrCardBrand;

final class PaymentMethodKrCard extends DTO
{
    public ?PaymentMethodKrCardBrand $brand;

    #[Length(max: 4), NullableField]
    public ?string $last4;
}
