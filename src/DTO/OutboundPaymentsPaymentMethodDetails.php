<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type46;

final class OutboundPaymentsPaymentMethodDetails extends DTO
{
    #[Required]
    public TreasurySharedResourceBillingDetails $billing_details;

    public OutboundPaymentsPaymentMethodDetailsFinancialAccount $financial_account;

    #[Required]
    public Type46 $type;

    public OutboundPaymentsPaymentMethodDetailsUsBankAccount $us_bank_account;
}
