<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    TreasurySharedResourceInitiatingPaymentMethodDetailsInitiatingPaymentMethodDetailsBalance,
    TreasurySharedResourceInitiatingPaymentMethodDetailsInitiatingPaymentMethodDetailsType
};

final class TreasurySharedResourceInitiatingPaymentMethodDetailsInitiatingPaymentMethodDetails extends DTO
{
    public TreasurySharedResourceInitiatingPaymentMethodDetailsInitiatingPaymentMethodDetailsBalance $balance;

    #[Required]
    public TreasurySharedResourceBillingDetails $billing_details;

    public ReceivedPaymentMethodDetailsFinancialAccount $financial_account;

    #[Length(max: 5000)]
    public string $issuing_card;

    #[Required]
    public TreasurySharedResourceInitiatingPaymentMethodDetailsInitiatingPaymentMethodDetailsType $type;

    public TreasurySharedResourceInitiatingPaymentMethodDetailsUsBankAccount $us_bank_account;
}
