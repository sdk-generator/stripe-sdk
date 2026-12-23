<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{BalanceDetailUngatedAvailable, BalanceDetailUngatedPending};

final class BalanceDetailUngated extends DTO
{
    #[Required]
    public BalanceDetailUngatedAvailable $available;

    #[Required]
    public BalanceDetailUngatedPending $pending;
}
