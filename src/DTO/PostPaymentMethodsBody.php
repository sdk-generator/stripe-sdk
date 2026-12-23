<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{AllowRedisplay, Type101};

final class PostPaymentMethodsBody extends DTO
{
    public PostPaymentMethodsBodyAcssDebit $acss_debit;

    public stdClass $affirm;

    public stdClass $afterpay_clearpay;

    public stdClass $alipay;

    public AllowRedisplay $allow_redisplay;

    public stdClass $alma;

    public stdClass $amazon_pay;

    public PostPaymentMethodsBodyAuBecsDebit $au_becs_debit;

    public PostPaymentMethodsBodyBacsDebit $bacs_debit;

    public stdClass $bancontact;

    public stdClass $billie;

    public PostPaymentMethodsBodyBillingDetails $billing_details;

    public stdClass $bizum;

    public stdClass $blik;

    public PostPaymentMethodsBodyBoleto $boleto;

    public stdClass $card;

    public stdClass $cashapp;

    public stdClass $crypto;

    public PostPaymentMethodsBodyCustom $custom;

    #[Length(max: 5000)]
    public string $customer;

    public stdClass $customer_balance;

    public PostPaymentMethodsBodyEps $eps;

    public StringMap $expand;

    public PostPaymentMethodsBodyFpx $fpx;

    public stdClass $giropay;

    public stdClass $grabpay;

    public PostPaymentMethodsBodyIdeal $ideal;

    public stdClass $interac_present;

    public stdClass $kakao_pay;

    public PostPaymentMethodsBodyKlarna $klarna;

    public stdClass $konbini;

    public stdClass $kr_card;

    public stdClass $link;

    public stdClass $mb_way;

    public StringMap $metadata;

    public stdClass $mobilepay;

    public stdClass $multibanco;

    public PostPaymentMethodsBodyNaverPay $naver_pay;

    public PostPaymentMethodsBodyNzBankAccount $nz_bank_account;

    public stdClass $oxxo;

    public PostPaymentMethodsBodyP24 $p24;

    public stdClass $pay_by_bank;

    public stdClass $payco;

    #[Length(max: 5000)]
    public string $payment_method;

    public stdClass $paynow;

    public stdClass $paypal;

    public stdClass $paypay;

    public PostPaymentMethodsBodyPayto $payto;

    public stdClass $pix;

    public stdClass $promptpay;

    public PostPaymentMethodsBodyRadarOptions $radar_options;

    public stdClass $revolut_pay;

    public stdClass $samsung_pay;

    public stdClass $satispay;

    public stdClass $scalapay;

    public PostPaymentMethodsBodySepaDebit $sepa_debit;

    public stdClass $sequra;

    public PostPaymentMethodsBodySofort $sofort;

    public stdClass $sunbit;

    public stdClass $swish;

    public stdClass $twint;

    public Type101 $type;

    public PostPaymentMethodsBodyUpi $upi;

    public PostPaymentMethodsBodyUsBankAccount $us_bank_account;

    public stdClass $wechat_pay;

    public stdClass $zip;
}
