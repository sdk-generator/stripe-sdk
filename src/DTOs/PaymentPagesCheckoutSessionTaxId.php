<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentPagesCheckoutSessionTaxIdType;

final class PaymentPagesCheckoutSessionTaxId extends DTO
{
    #[Required]
    public PaymentPagesCheckoutSessionTaxIdType $type;

    #[Length(max: 5000), NullableField]
    public ?string $value;
}
