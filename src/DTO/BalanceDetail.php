<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BalanceDetailAvailable;

final class BalanceDetail extends DTO
{
    #[Required]
    public BalanceDetailAvailable $available;
}
