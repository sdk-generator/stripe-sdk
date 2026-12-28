<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionAfterExpirationRecovery extends DTO
{
    #[Required]
    public bool $allow_promotion_codes;

    #[Required]
    public bool $enabled;

    public ?int $expires_at;

    #[Length(max: 5000), NullableField]
    public ?string $url;
}
