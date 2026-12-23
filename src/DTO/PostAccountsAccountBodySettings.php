<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodySettings extends DTO
{
    public PostAccountsAccountBodySettingsBacsDebitPayments $bacs_debit_payments;

    public PostAccountsAccountBodySettingsBranding $branding;

    public PostAccountsAccountBodySettingsCardIssuing $card_issuing;

    public PostAccountsAccountBodySettingsCardPayments $card_payments;

    public PostAccountsAccountBodySettingsInvoices $invoices;

    public PostAccountsAccountBodySettingsPayments $payments;

    public PostAccountsAccountBodySettingsPayouts $payouts;

    public PostAccountsAccountBodySettingsPaypayPayments $paypay_payments;

    public PostAccountsAccountBodySettingsSepaDebitPayments $sepa_debit_payments;

    public PostAccountsAccountBodySettingsTreasury $treasury;
}
