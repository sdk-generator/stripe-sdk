<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{AllowRedisplay, Type110};

final class PostPaymentIntentsBodyPaymentMethodData extends DTO
{
    public PostPaymentIntentsBodyPaymentMethodDataAcssDebit $acss_debit;

    public stdClass $affirm;

    public stdClass $afterpay_clearpay;

    public stdClass $alipay;

    public AllowRedisplay $allow_redisplay;

    public stdClass $alma;

    public stdClass $amazon_pay;

    public PostPaymentIntentsBodyPaymentMethodDataAuBecsDebit $au_becs_debit;

    public PostPaymentIntentsBodyPaymentMethodDataBacsDebit $bacs_debit;

    public stdClass $bancontact;

    public stdClass $billie;

    public PostPaymentIntentsBodyPaymentMethodDataBillingDetails $billing_details;

    public stdClass $bizum;

    public stdClass $blik;

    public PostPaymentIntentsBodyPaymentMethodDataBoleto $boleto;

    public stdClass $cashapp;

    public stdClass $crypto;

    public stdClass $customer_balance;

    public PostPaymentIntentsBodyPaymentMethodDataEps $eps;

    public PostPaymentIntentsBodyPaymentMethodDataFpx $fpx;

    public stdClass $giropay;

    public stdClass $grabpay;

    public PostPaymentIntentsBodyPaymentMethodDataIdeal $ideal;

    public stdClass $interac_present;

    public stdClass $kakao_pay;

    public PostPaymentIntentsBodyPaymentMethodDataKlarna $klarna;

    public stdClass $konbini;

    public stdClass $kr_card;

    public stdClass $link;

    public stdClass $mb_way;

    public StringMap $metadata;

    public stdClass $mobilepay;

    public stdClass $multibanco;

    public PostPaymentIntentsBodyPaymentMethodDataNaverPay $naver_pay;

    public PostPaymentIntentsBodyPaymentMethodDataNzBankAccount $nz_bank_account;

    public stdClass $oxxo;

    public PostPaymentIntentsBodyPaymentMethodDataP24 $p24;

    public stdClass $pay_by_bank;

    public stdClass $payco;

    public stdClass $paynow;

    public stdClass $paypal;

    public stdClass $paypay;

    public PostPaymentIntentsBodyPaymentMethodDataPayto $payto;

    public stdClass $pix;

    public stdClass $promptpay;

    public PostPaymentIntentsBodyPaymentMethodDataRadarOptions $radar_options;

    public stdClass $revolut_pay;

    public stdClass $samsung_pay;

    public stdClass $satispay;

    public stdClass $scalapay;

    public PostPaymentIntentsBodyPaymentMethodDataSepaDebit $sepa_debit;

    public stdClass $sequra;

    public PostPaymentIntentsBodyPaymentMethodDataSofort $sofort;

    public stdClass $sunbit;

    public stdClass $swish;

    public stdClass $twint;

    #[Required]
    public Type110 $type;

    public PostPaymentIntentsBodyPaymentMethodDataUpi $upi;

    public PostPaymentIntentsBodyPaymentMethodDataUsBankAccount $us_bank_account;

    public stdClass $wechat_pay;

    public stdClass $zip;
}
