<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BankConnectionsResourceLinkAccountSessionLimits extends DTO
{
    #[Required]
    public int $accounts;
}
