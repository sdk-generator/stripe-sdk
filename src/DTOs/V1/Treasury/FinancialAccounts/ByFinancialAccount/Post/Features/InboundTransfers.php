<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post\Features\InboundTransfers\Ach;

final class InboundTransfers extends DTO
{
    public Ach $ach;
}
