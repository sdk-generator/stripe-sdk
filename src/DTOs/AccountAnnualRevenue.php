<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class AccountAnnualRevenue extends DTO
{
    public ?int $amount;

    public ?string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $fiscal_year_end;
}
