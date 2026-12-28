<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreditBalance extends DTO
{
    #[Required]
    public BillingCreditGrantsResourceAmount $available_balance;

    #[Required]
    public BillingCreditGrantsResourceAmount $ledger_balance;
}
