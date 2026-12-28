<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IntegerMap;

final class BankConnectionsResourceBalanceApiResourceCashBalance extends DTO
{
    public ?IntegerMap $available;
}
