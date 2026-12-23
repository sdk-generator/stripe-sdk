<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostInvoicesBodyPaymentSettingsPaymentMethodOptions extends DTO
{
    public string|PostInvoicesBodyPaymentSettingsPaymentMethodOptionsAcssDebitOption1 $acss_debit;

    public string|PostInvoicesBodyPaymentSettingsPaymentMethodOptionsBancontactOption1 $bancontact;

    public string|PostInvoicesBodyPaymentSettingsPaymentMethodOptionsBillieOption1 $billie;

    public string|stdClass $blik;

    public string|PostInvoicesBodyPaymentSettingsPaymentMethodOptionsCardOption1 $card;

    public string|PostInvoicesBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1 $customer_balance;

    public string|stdClass $konbini;

    public string|PostInvoicesBodyPaymentSettingsPaymentMethodOptionsPaytoOption1 $payto;

    public string|PostInvoicesBodyPaymentSettingsPaymentMethodOptionsPixOption1 $pix;

    public string|stdClass $sepa_debit;

    public string|PostInvoicesBodyPaymentSettingsPaymentMethodOptionsUpiOption1 $upi;

    public string|PostInvoicesBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1 $us_bank_account;
}
