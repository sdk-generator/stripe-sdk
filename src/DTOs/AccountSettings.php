<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AccountSettings extends DTO
{
    public AccountBacsDebitPaymentsSettings $bacs_debit_payments;

    #[Required]
    public AccountBrandingSettings $branding;

    public AccountCardIssuingSettings $card_issuing;

    #[Required]
    public AccountCardPaymentsSettings $card_payments;

    #[Required]
    public AccountDashboardSettings $dashboard;

    public AccountInvoicesSettings $invoices;

    #[Required]
    public AccountPaymentsSettings $payments;

    public AccountPayoutSettings $payouts;

    public AccountPaypayPaymentsSettings $paypay_payments;

    public AccountSepaDebitPaymentsSettings $sepa_debit_payments;

    public AccountTreasurySettings $treasury;
}
