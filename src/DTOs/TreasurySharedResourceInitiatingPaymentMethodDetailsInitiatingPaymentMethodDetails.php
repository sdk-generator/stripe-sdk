<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Balance, Type97};

final class TreasurySharedResourceInitiatingPaymentMethodDetailsInitiatingPaymentMethodDetails extends DTO
{
    public Balance $balance;

    #[Required]
    public TreasurySharedResourceBillingDetails $billing_details;

    public ReceivedPaymentMethodDetailsFinancialAccount $financial_account;

    #[Length(max: 5000)]
    public string $issuing_card;

    #[Required]
    public Type97 $type;

    public TreasurySharedResourceInitiatingPaymentMethodDetailsUsBankAccount $us_bank_account;
}
