<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage2;

final class PaymentMethodOptionsKonbini extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $confirmation_number;

    public ?int $expires_after_days;

    public ?int $expires_at;

    #[Length(max: 5000), NullableField]
    public ?string $product_description;

    public SetupFutureUsage2 $setup_future_usage;
}
