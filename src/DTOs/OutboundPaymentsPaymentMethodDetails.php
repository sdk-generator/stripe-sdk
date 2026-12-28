<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\OutboundPaymentsPaymentMethodDetailsType;

final class OutboundPaymentsPaymentMethodDetails extends DTO
{
    #[Required]
    public TreasurySharedResourceBillingDetails $billing_details;

    public OutboundPaymentsPaymentMethodDetailsFinancialAccount $financial_account;

    #[Required]
    public OutboundPaymentsPaymentMethodDetailsType $type;

    public OutboundPaymentsPaymentMethodDetailsUsBankAccount $us_bank_account;
}
