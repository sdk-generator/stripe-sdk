<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionKonbini extends DTO
{
    #[Required]
    public int $expires_at;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_voucher_url;

    #[Required]
    public PaymentIntentNextActionKonbiniStores $stores;
}
