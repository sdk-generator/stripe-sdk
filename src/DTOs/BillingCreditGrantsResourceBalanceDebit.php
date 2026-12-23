<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type15;

final class BillingCreditGrantsResourceBalanceDebit extends DTO
{
    #[Required]
    public BillingCreditGrantsResourceAmount $amount;

    public ?BillingCreditGrantsResourceBalanceCreditsApplied $credits_applied;

    #[Required]
    public Type15 $type;
}
