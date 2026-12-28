<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\BusinessProfile;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MonthlyEstimatedRevenue extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;
}
