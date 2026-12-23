<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodySettings extends DTO
{
    public PostAccountsBodySettingsBacsDebitPayments $bacs_debit_payments;

    public PostAccountsBodySettingsBranding $branding;

    public PostAccountsBodySettingsCardIssuing $card_issuing;

    public PostAccountsBodySettingsCardPayments $card_payments;

    public PostAccountsBodySettingsInvoices $invoices;

    public PostAccountsBodySettingsPayments $payments;

    public PostAccountsBodySettingsPayouts $payouts;

    public PostAccountsBodySettingsPaypayPayments $paypay_payments;

    public PostAccountsBodySettingsSepaDebitPayments $sepa_debit_payments;

    public PostAccountsBodySettingsTreasury $treasury;
}
