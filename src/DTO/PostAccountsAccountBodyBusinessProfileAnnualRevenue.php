<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodyBusinessProfileAnnualRevenue extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $fiscal_year_end;
}
