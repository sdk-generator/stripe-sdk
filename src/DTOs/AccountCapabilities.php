<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    AccountCapabilitiesAcssDebitPayments, AccountCapabilitiesAffirmPayments,
    AccountCapabilitiesAfterpayClearpayPayments, AccountCapabilitiesAlmaPayments, AccountCapabilitiesAmazonPayPayments,
    AccountCapabilitiesAppDistribution, AccountCapabilitiesAuBecsDebitPayments, AccountCapabilitiesBacsDebitPayments,
    AccountCapabilitiesBancontactPayments, AccountCapabilitiesBankTransferPayments, AccountCapabilitiesBilliePayments,
    AccountCapabilitiesBizumPayments, AccountCapabilitiesBlikPayments, AccountCapabilitiesBlikRecurringPayments,
    AccountCapabilitiesBoletoPayments, AccountCapabilitiesCardIssuing, AccountCapabilitiesCardPayments,
    AccountCapabilitiesCartesBancairesPayments, AccountCapabilitiesCashappPayments, AccountCapabilitiesCryptoPayments,
    AccountCapabilitiesEpsPayments, AccountCapabilitiesFpxPayments, AccountCapabilitiesGbBankTransferPayments,
    AccountCapabilitiesGiropayPayments, AccountCapabilitiesGrabpayPayments, AccountCapabilitiesIdealPayments,
    AccountCapabilitiesIndiaInternationalPayments, AccountCapabilitiesJcbPayments,
    AccountCapabilitiesJpBankTransferPayments, AccountCapabilitiesKakaoPayPayments, AccountCapabilitiesKlarnaPayments,
    AccountCapabilitiesKonbiniPayments, AccountCapabilitiesKrCardPayments, AccountCapabilitiesLegacyPayments,
    AccountCapabilitiesLinkPayments, AccountCapabilitiesMbWayPayments, AccountCapabilitiesMobilepayPayments,
    AccountCapabilitiesMultibancoPayments, AccountCapabilitiesMxBankTransferPayments,
    AccountCapabilitiesNaverPayPayments, AccountCapabilitiesNzBankAccountBecsDebitPayments,
    AccountCapabilitiesOxxoPayments, AccountCapabilitiesP24Payments, AccountCapabilitiesPayByBankPayments,
    AccountCapabilitiesPaycoPayments, AccountCapabilitiesPaynowPayments, AccountCapabilitiesPaypayPayments,
    AccountCapabilitiesPaytoPayments, AccountCapabilitiesPixPayments, AccountCapabilitiesPromptpayPayments,
    AccountCapabilitiesRevolutPayPayments, AccountCapabilitiesSamsungPayPayments, AccountCapabilitiesSatispayPayments,
    AccountCapabilitiesScalapayPayments, AccountCapabilitiesSepaBankTransferPayments,
    AccountCapabilitiesSepaDebitPayments, AccountCapabilitiesSequraPayments, AccountCapabilitiesSofortPayments,
    AccountCapabilitiesSunbitPayments, AccountCapabilitiesSwishPayments, AccountCapabilitiesTaxReportingUs1099K,
    AccountCapabilitiesTaxReportingUs1099Misc, AccountCapabilitiesTransfers, AccountCapabilitiesTreasury,
    AccountCapabilitiesTwintPayments, AccountCapabilitiesUpiPayments, AccountCapabilitiesUsBankAccountAchPayments,
    AccountCapabilitiesUsBankTransferPayments, AccountCapabilitiesZipPayments
};

final class AccountCapabilities extends DTO
{
    public AccountCapabilitiesAcssDebitPayments $acss_debit_payments;

    public AccountCapabilitiesAffirmPayments $affirm_payments;

    public AccountCapabilitiesAfterpayClearpayPayments $afterpay_clearpay_payments;

    public AccountCapabilitiesAlmaPayments $alma_payments;

    public AccountCapabilitiesAmazonPayPayments $amazon_pay_payments;

    public AccountCapabilitiesAppDistribution $app_distribution;

    public AccountCapabilitiesAuBecsDebitPayments $au_becs_debit_payments;

    public AccountCapabilitiesBacsDebitPayments $bacs_debit_payments;

    public AccountCapabilitiesBancontactPayments $bancontact_payments;

    public AccountCapabilitiesBankTransferPayments $bank_transfer_payments;

    public AccountCapabilitiesBilliePayments $billie_payments;

    public AccountCapabilitiesBizumPayments $bizum_payments;

    public AccountCapabilitiesBlikPayments $blik_payments;

    public AccountCapabilitiesBlikRecurringPayments $blik_recurring_payments;

    public AccountCapabilitiesBoletoPayments $boleto_payments;

    public AccountCapabilitiesCardIssuing $card_issuing;

    public AccountCapabilitiesCardPayments $card_payments;

    public AccountCapabilitiesCartesBancairesPayments $cartes_bancaires_payments;

    public AccountCapabilitiesCashappPayments $cashapp_payments;

    public AccountCapabilitiesCryptoPayments $crypto_payments;

    public AccountCapabilitiesEpsPayments $eps_payments;

    public AccountCapabilitiesFpxPayments $fpx_payments;

    public AccountCapabilitiesGbBankTransferPayments $gb_bank_transfer_payments;

    public AccountCapabilitiesGiropayPayments $giropay_payments;

    public AccountCapabilitiesGrabpayPayments $grabpay_payments;

    public AccountCapabilitiesIdealPayments $ideal_payments;

    public AccountCapabilitiesIndiaInternationalPayments $india_international_payments;

    public AccountCapabilitiesJcbPayments $jcb_payments;

    public AccountCapabilitiesJpBankTransferPayments $jp_bank_transfer_payments;

    public AccountCapabilitiesKakaoPayPayments $kakao_pay_payments;

    public AccountCapabilitiesKlarnaPayments $klarna_payments;

    public AccountCapabilitiesKonbiniPayments $konbini_payments;

    public AccountCapabilitiesKrCardPayments $kr_card_payments;

    public AccountCapabilitiesLegacyPayments $legacy_payments;

    public AccountCapabilitiesLinkPayments $link_payments;

    public AccountCapabilitiesMbWayPayments $mb_way_payments;

    public AccountCapabilitiesMobilepayPayments $mobilepay_payments;

    public AccountCapabilitiesMultibancoPayments $multibanco_payments;

    public AccountCapabilitiesMxBankTransferPayments $mx_bank_transfer_payments;

    public AccountCapabilitiesNaverPayPayments $naver_pay_payments;

    public AccountCapabilitiesNzBankAccountBecsDebitPayments $nz_bank_account_becs_debit_payments;

    public AccountCapabilitiesOxxoPayments $oxxo_payments;

    public AccountCapabilitiesP24Payments $p24_payments;

    public AccountCapabilitiesPayByBankPayments $pay_by_bank_payments;

    public AccountCapabilitiesPaycoPayments $payco_payments;

    public AccountCapabilitiesPaynowPayments $paynow_payments;

    public AccountCapabilitiesPaypayPayments $paypay_payments;

    public AccountCapabilitiesPaytoPayments $payto_payments;

    public AccountCapabilitiesPixPayments $pix_payments;

    public AccountCapabilitiesPromptpayPayments $promptpay_payments;

    public AccountCapabilitiesRevolutPayPayments $revolut_pay_payments;

    public AccountCapabilitiesSamsungPayPayments $samsung_pay_payments;

    public AccountCapabilitiesSatispayPayments $satispay_payments;

    public AccountCapabilitiesScalapayPayments $scalapay_payments;

    public AccountCapabilitiesSepaBankTransferPayments $sepa_bank_transfer_payments;

    public AccountCapabilitiesSepaDebitPayments $sepa_debit_payments;

    public AccountCapabilitiesSequraPayments $sequra_payments;

    public AccountCapabilitiesSofortPayments $sofort_payments;

    public AccountCapabilitiesSunbitPayments $sunbit_payments;

    public AccountCapabilitiesSwishPayments $swish_payments;

    public AccountCapabilitiesTaxReportingUs1099K $tax_reporting_us_1099_k;

    public AccountCapabilitiesTaxReportingUs1099Misc $tax_reporting_us_1099_misc;

    public AccountCapabilitiesTransfers $transfers;

    public AccountCapabilitiesTreasury $treasury;

    public AccountCapabilitiesTwintPayments $twint_payments;

    public AccountCapabilitiesUpiPayments $upi_payments;

    public AccountCapabilitiesUsBankAccountAchPayments $us_bank_account_ach_payments;

    public AccountCapabilitiesUsBankTransferPayments $us_bank_transfer_payments;

    public AccountCapabilitiesZipPayments $zip_payments;
}
