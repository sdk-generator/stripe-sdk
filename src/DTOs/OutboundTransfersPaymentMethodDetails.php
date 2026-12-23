<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\OutboundTransfersPaymentMethodDetailsType;

final class OutboundTransfersPaymentMethodDetails extends DTO
{
    #[Required]
    public TreasurySharedResourceBillingDetails $billing_details;

    public OutboundTransfersPaymentMethodDetailsFinancialAccount $financial_account;

    #[Required]
    public OutboundTransfersPaymentMethodDetailsType $type;

    public OutboundTransfersPaymentMethodDetailsUsBankAccount $us_bank_account;
}
