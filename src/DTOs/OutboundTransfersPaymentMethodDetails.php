<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type48;

final class OutboundTransfersPaymentMethodDetails extends DTO
{
    #[Required]
    public TreasurySharedResourceBillingDetails $billing_details;

    public OutboundTransfersPaymentMethodDetailsFinancialAccount $financial_account;

    #[Required]
    public Type48 $type;

    public OutboundTransfersPaymentMethodDetailsUsBankAccount $us_bank_account;
}
