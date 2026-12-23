<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\BusinessProfile;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AnnualRevenue extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $fiscal_year_end;
}
