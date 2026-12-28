<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class IssuingCardWallets extends DTO
{
    #[Required]
    public IssuingCardApplePay $apple_pay;

    #[Required]
    public IssuingCardGooglePay $google_pay;

    #[Length(max: 5000), NullableField]
    public ?string $primary_account_identifier;
}
