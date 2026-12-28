<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PaymentIntentPaymentMethodOptions extends DTO
{
    public stdClass $acss_debit;

    public stdClass $affirm;

    public stdClass $afterpay_clearpay;

    public stdClass $alipay;

    public stdClass $alma;

    public stdClass $amazon_pay;

    public stdClass $au_becs_debit;

    public stdClass $bacs_debit;

    public stdClass $bancontact;

    public stdClass $billie;

    public stdClass $bizum;

    public stdClass $blik;

    public stdClass $boleto;

    public stdClass $card;

    public stdClass $card_present;

    public stdClass $cashapp;

    public stdClass $crypto;

    public stdClass $customer_balance;

    public stdClass $eps;

    public stdClass $fpx;

    public stdClass $giropay;

    public stdClass $grabpay;

    public stdClass $ideal;

    public stdClass $interac_present;

    public stdClass $kakao_pay;

    public stdClass $klarna;

    public stdClass $konbini;

    public stdClass $kr_card;

    public stdClass $link;

    public stdClass $mb_way;

    public stdClass $mobilepay;

    public stdClass $multibanco;

    public stdClass $naver_pay;

    public stdClass $nz_bank_account;

    public stdClass $oxxo;

    public stdClass $p24;

    public stdClass $pay_by_bank;

    public stdClass $payco;

    public stdClass $paynow;

    public stdClass $paypal;

    public stdClass $paypay;

    public stdClass $payto;

    public stdClass $pix;

    public stdClass $promptpay;

    public stdClass $revolut_pay;

    public stdClass $samsung_pay;

    public stdClass $satispay;

    public stdClass $scalapay;

    public stdClass $sepa_debit;

    public stdClass $sequra;

    public stdClass $sofort;

    public stdClass $sunbit;

    public stdClass $swish;

    public stdClass $twint;

    public stdClass $upi;

    public stdClass $us_bank_account;

    public stdClass $wechat_pay;

    public stdClass $zip;
}
