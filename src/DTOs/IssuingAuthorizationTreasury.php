<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class IssuingAuthorizationTreasury extends DTO
{
    #[Required]
    public Strings $received_credits;

    #[Required]
    public Strings $received_debits;

    #[Length(max: 5000), NullableField]
    public ?string $transaction;
}
