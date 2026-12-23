<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type14;

final class BillingCreditGrantsResourceBalanceCredit extends DTO
{
    #[Required]
    public BillingCreditGrantsResourceAmount $amount;

    public ?BillingCreditGrantsResourceBalanceCreditsApplicationInvoiceVoided $credits_application_invoice_voided;

    #[Required]
    public Type14 $type;
}
