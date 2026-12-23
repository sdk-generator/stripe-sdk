<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IntegerMap;
use \StripeSDK\Enums\BankConnectionsResourceBalanceType;

final class BankConnectionsResourceBalance extends DTO
{
    #[Required]
    public int $as_of;

    public BankConnectionsResourceBalanceApiResourceCashBalance $cash;

    public BankConnectionsResourceBalanceApiResourceCreditBalance $credit;

    #[Required]
    public IntegerMap $current;

    #[Required]
    public BankConnectionsResourceBalanceType $type;
}
