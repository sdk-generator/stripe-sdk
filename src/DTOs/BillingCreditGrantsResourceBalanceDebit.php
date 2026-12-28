<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BillingCreditGrantsResourceBalanceDebitType;

final class BillingCreditGrantsResourceBalanceDebit extends DTO
{
    #[Required]
    public BillingCreditGrantsResourceAmount $amount;

    public ?BillingCreditGrantsResourceBalanceCreditsApplied $credits_applied;

    #[Required]
    public BillingCreditGrantsResourceBalanceDebitType $type;
}
