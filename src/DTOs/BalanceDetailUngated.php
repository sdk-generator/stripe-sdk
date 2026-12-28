<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BalanceAmountArray;

final class BalanceDetailUngated extends DTO
{
    #[Required]
    public BalanceAmountArray $available;

    #[Required]
    public BalanceAmountArray $pending;
}
