<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BillingCreditGrantsResourceBalanceCreditType;

final class BillingCreditGrantsResourceBalanceCredit extends DTO
{
    #[Required]
    public BillingCreditGrantsResourceAmount $amount;

    public ?BillingCreditGrantsResourceBalanceCreditsApplicationInvoiceVoided $credits_application_invoice_voided;

    #[Required]
    public BillingCreditGrantsResourceBalanceCreditType $type;
}
