<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptions extends DTO
{
    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsAcssDebitOption1 $acss_debit;

    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsBancontactOption1 $bancontact;

    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsBillieOption1 $billie;

    public string|stdClass $blik;

    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsCardOption1 $card;

    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsCustomerBalanceOption1 $customer_balance;

    public string|stdClass $konbini;

    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsPaytoOption1 $payto;

    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsPixOption1 $pix;

    public string|stdClass $sepa_debit;

    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsUpiOption1 $upi;

    public string|PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1 $us_bank_account;
}
