<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DepositInsurance extends DTO
{
    #[Required]
    public bool $requested;
}
