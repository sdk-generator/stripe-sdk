<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post\OutboundTransfers;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UsDomesticWire extends DTO
{
    #[Required]
    public bool $requested;
}
