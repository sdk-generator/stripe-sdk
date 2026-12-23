<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\FinancialAddresses;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Aba extends DTO
{
    #[Required]
    public bool $requested;
}
