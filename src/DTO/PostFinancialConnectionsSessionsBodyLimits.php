<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostFinancialConnectionsSessionsBodyLimits extends DTO
{
    #[Required]
    public int|string $accounts;
}
