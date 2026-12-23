<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodyCapabilities extends DTO
{
    public PostAccountsBodyCapabilitiesAcssDebitPayments $acss_debit_payments;

    public PostAccountsBodyCapabilitiesAffirmPayments $affirm_payments;

    public PostAccountsBodyCapabilitiesAfterpayClearpayPayments $afterpay_clearpay_payments;

    public PostAccountsBodyCapabilitiesAlmaPayments $alma_payments;

    public PostAccountsBodyCapabilitiesAmazonPayPayments $amazon_pay_payments;

    public PostAccountsBodyCapabilitiesAppDistribution $app_distribution;

    public PostAccountsBodyCapabilitiesAuBecsDebitPayments $au_becs_debit_payments;

    public PostAccountsBodyCapabilitiesBacsDebitPayments $bacs_debit_payments;

    public PostAccountsBodyCapabilitiesBancontactPayments $bancontact_payments;

    public PostAccountsBodyCapabilitiesBankTransferPayments $bank_transfer_payments;

    public PostAccountsBodyCapabilitiesBilliePayments $billie_payments;

    public PostAccountsBodyCapabilitiesBizumPayments $bizum_payments;

    public PostAccountsBodyCapabilitiesBlikPayments $blik_payments;

    public PostAccountsBodyCapabilitiesBlikRecurringPayments $blik_recurring_payments;

    public PostAccountsBodyCapabilitiesBoletoPayments $boleto_payments;

    public PostAccountsBodyCapabilitiesCardIssuing $card_issuing;

    public PostAccountsBodyCapabilitiesCardPayments $card_payments;

    public PostAccountsBodyCapabilitiesCartesBancairesPayments $cartes_bancaires_payments;

    public PostAccountsBodyCapabilitiesCashappPayments $cashapp_payments;

    public PostAccountsBodyCapabilitiesCryptoPayments $crypto_payments;

    public PostAccountsBodyCapabilitiesEpsPayments $eps_payments;

    public PostAccountsBodyCapabilitiesFpxPayments $fpx_payments;

    public PostAccountsBodyCapabilitiesGbBankTransferPayments $gb_bank_transfer_payments;

    public PostAccountsBodyCapabilitiesGiropayPayments $giropay_payments;

    public PostAccountsBodyCapabilitiesGrabpayPayments $grabpay_payments;

    public PostAccountsBodyCapabilitiesIdealPayments $ideal_payments;

    public PostAccountsBodyCapabilitiesIndiaInternationalPayments $india_international_payments;

    public PostAccountsBodyCapabilitiesJcbPayments $jcb_payments;

    public PostAccountsBodyCapabilitiesJpBankTransferPayments $jp_bank_transfer_payments;

    public PostAccountsBodyCapabilitiesKakaoPayPayments $kakao_pay_payments;

    public PostAccountsBodyCapabilitiesKlarnaPayments $klarna_payments;

    public PostAccountsBodyCapabilitiesKonbiniPayments $konbini_payments;

    public PostAccountsBodyCapabilitiesKrCardPayments $kr_card_payments;

    public PostAccountsBodyCapabilitiesLegacyPayments $legacy_payments;

    public PostAccountsBodyCapabilitiesLinkPayments $link_payments;

    public PostAccountsBodyCapabilitiesMbWayPayments $mb_way_payments;

    public PostAccountsBodyCapabilitiesMobilepayPayments $mobilepay_payments;

    public PostAccountsBodyCapabilitiesMultibancoPayments $multibanco_payments;

    public PostAccountsBodyCapabilitiesMxBankTransferPayments $mx_bank_transfer_payments;

    public PostAccountsBodyCapabilitiesNaverPayPayments $naver_pay_payments;

    public PostAccountsBodyCapabilitiesNzBankAccountBecsDebitPayments $nz_bank_account_becs_debit_payments;

    public PostAccountsBodyCapabilitiesOxxoPayments $oxxo_payments;

    public PostAccountsBodyCapabilitiesP24Payments $p24_payments;

    public PostAccountsBodyCapabilitiesPayByBankPayments $pay_by_bank_payments;

    public PostAccountsBodyCapabilitiesPaycoPayments $payco_payments;

    public PostAccountsBodyCapabilitiesPaynowPayments $paynow_payments;

    public PostAccountsBodyCapabilitiesPaypayPayments $paypay_payments;

    public PostAccountsBodyCapabilitiesPaytoPayments $payto_payments;

    public PostAccountsBodyCapabilitiesPixPayments $pix_payments;

    public PostAccountsBodyCapabilitiesPromptpayPayments $promptpay_payments;

    public PostAccountsBodyCapabilitiesRevolutPayPayments $revolut_pay_payments;

    public PostAccountsBodyCapabilitiesSamsungPayPayments $samsung_pay_payments;

    public PostAccountsBodyCapabilitiesSatispayPayments $satispay_payments;

    public PostAccountsBodyCapabilitiesScalapayPayments $scalapay_payments;

    public PostAccountsBodyCapabilitiesSepaBankTransferPayments $sepa_bank_transfer_payments;

    public PostAccountsBodyCapabilitiesSepaDebitPayments $sepa_debit_payments;

    public PostAccountsBodyCapabilitiesSequraPayments $sequra_payments;

    public PostAccountsBodyCapabilitiesSofortPayments $sofort_payments;

    public PostAccountsBodyCapabilitiesSunbitPayments $sunbit_payments;

    public PostAccountsBodyCapabilitiesSwishPayments $swish_payments;

    public PostAccountsBodyCapabilitiesTaxReportingUs1099K $tax_reporting_us_1099_k;

    public PostAccountsBodyCapabilitiesTaxReportingUs1099Misc $tax_reporting_us_1099_misc;

    public PostAccountsBodyCapabilitiesTransfers $transfers;

    public PostAccountsBodyCapabilitiesTreasury $treasury;

    public PostAccountsBodyCapabilitiesTwintPayments $twint_payments;

    public PostAccountsBodyCapabilitiesUpiPayments $upi_payments;

    public PostAccountsBodyCapabilitiesUsBankAccountAchPayments $us_bank_account_ach_payments;

    public PostAccountsBodyCapabilitiesUsBankTransferPayments $us_bank_transfer_payments;

    public PostAccountsBodyCapabilitiesZipPayments $zip_payments;
}
