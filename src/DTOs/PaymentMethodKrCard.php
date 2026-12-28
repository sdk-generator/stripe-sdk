<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDetailsKrCardBrand;

final class PaymentMethodKrCard extends DTO
{
    public ?PaymentMethodDetailsKrCardBrand $brand;

    #[Length(max: 4), NullableField]
    public ?string $last4;
}
