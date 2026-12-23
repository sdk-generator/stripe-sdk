<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type36;

final class PaymentPagesCheckoutSessionTaxId extends DTO
{
    #[Required]
    public Type36 $type;

    #[Length(max: 5000), NullableField]
    public ?string $value;
}
