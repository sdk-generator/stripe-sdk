<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AcssDebitPayments;

final class AccountCapabilities extends DTO
{
    public AcssDebitPayments $acss_debit_payments;

    public AcssDebitPayments $affirm_payments;

    public AcssDebitPayments $afterpay_clearpay_payments;

    public AcssDebitPayments $alma_payments;

    public AcssDebitPayments $amazon_pay_payments;

    public AcssDebitPayments $app_distribution;

    public AcssDebitPayments $au_becs_debit_payments;

    public AcssDebitPayments $bacs_debit_payments;

    public AcssDebitPayments $bancontact_payments;

    public AcssDebitPayments $bank_transfer_payments;

    public AcssDebitPayments $billie_payments;

    public AcssDebitPayments $bizum_payments;

    public AcssDebitPayments $blik_payments;

    public AcssDebitPayments $blik_recurring_payments;

    public AcssDebitPayments $boleto_payments;

    public AcssDebitPayments $card_issuing;

    public AcssDebitPayments $card_payments;

    public AcssDebitPayments $cartes_bancaires_payments;

    public AcssDebitPayments $cashapp_payments;

    public AcssDebitPayments $crypto_payments;

    public AcssDebitPayments $eps_payments;

    public AcssDebitPayments $fpx_payments;

    public AcssDebitPayments $gb_bank_transfer_payments;

    public AcssDebitPayments $giropay_payments;

    public AcssDebitPayments $grabpay_payments;

    public AcssDebitPayments $ideal_payments;

    public AcssDebitPayments $india_international_payments;

    public AcssDebitPayments $jcb_payments;

    public AcssDebitPayments $jp_bank_transfer_payments;

    public AcssDebitPayments $kakao_pay_payments;

    public AcssDebitPayments $klarna_payments;

    public AcssDebitPayments $konbini_payments;

    public AcssDebitPayments $kr_card_payments;

    public AcssDebitPayments $legacy_payments;

    public AcssDebitPayments $link_payments;

    public AcssDebitPayments $mb_way_payments;

    public AcssDebitPayments $mobilepay_payments;

    public AcssDebitPayments $multibanco_payments;

    public AcssDebitPayments $mx_bank_transfer_payments;

    public AcssDebitPayments $naver_pay_payments;

    public AcssDebitPayments $nz_bank_account_becs_debit_payments;

    public AcssDebitPayments $oxxo_payments;

    public AcssDebitPayments $p24_payments;

    public AcssDebitPayments $pay_by_bank_payments;

    public AcssDebitPayments $payco_payments;

    public AcssDebitPayments $paynow_payments;

    public AcssDebitPayments $paypay_payments;

    public AcssDebitPayments $payto_payments;

    public AcssDebitPayments $pix_payments;

    public AcssDebitPayments $promptpay_payments;

    public AcssDebitPayments $revolut_pay_payments;

    public AcssDebitPayments $samsung_pay_payments;

    public AcssDebitPayments $satispay_payments;

    public AcssDebitPayments $scalapay_payments;

    public AcssDebitPayments $sepa_bank_transfer_payments;

    public AcssDebitPayments $sepa_debit_payments;

    public AcssDebitPayments $sequra_payments;

    public AcssDebitPayments $sofort_payments;

    public AcssDebitPayments $sunbit_payments;

    public AcssDebitPayments $swish_payments;

    public AcssDebitPayments $tax_reporting_us_1099_k;

    public AcssDebitPayments $tax_reporting_us_1099_misc;

    public AcssDebitPayments $transfers;

    public AcssDebitPayments $treasury;

    public AcssDebitPayments $twint_payments;

    public AcssDebitPayments $upi_payments;

    public AcssDebitPayments $us_bank_account_ach_payments;

    public AcssDebitPayments $us_bank_transfer_payments;

    public AcssDebitPayments $zip_payments;
}
