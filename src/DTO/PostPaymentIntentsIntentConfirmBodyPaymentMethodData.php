<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{AllowRedisplay, Type105};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodData extends DTO
{
    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataAcssDebit $acss_debit;

    public stdClass $affirm;

    public stdClass $afterpay_clearpay;

    public stdClass $alipay;

    public AllowRedisplay $allow_redisplay;

    public stdClass $alma;

    public stdClass $amazon_pay;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataAuBecsDebit $au_becs_debit;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataBacsDebit $bacs_debit;

    public stdClass $bancontact;

    public stdClass $billie;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataBillingDetails $billing_details;

    public stdClass $bizum;

    public stdClass $blik;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataBoleto $boleto;

    public stdClass $cashapp;

    public stdClass $crypto;

    public stdClass $customer_balance;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataEps $eps;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataFpx $fpx;

    public stdClass $giropay;

    public stdClass $grabpay;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataIdeal $ideal;

    public stdClass $interac_present;

    public stdClass $kakao_pay;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataKlarna $klarna;

    public stdClass $konbini;

    public stdClass $kr_card;

    public stdClass $link;

    public stdClass $mb_way;

    public StringMap $metadata;

    public stdClass $mobilepay;

    public stdClass $multibanco;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataNaverPay $naver_pay;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataNzBankAccount $nz_bank_account;

    public stdClass $oxxo;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataP24 $p24;

    public stdClass $pay_by_bank;

    public stdClass $payco;

    public stdClass $paynow;

    public stdClass $paypal;

    public stdClass $paypay;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataPayto $payto;

    public stdClass $pix;

    public stdClass $promptpay;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataRadarOptions $radar_options;

    public stdClass $revolut_pay;

    public stdClass $samsung_pay;

    public stdClass $satispay;

    public stdClass $scalapay;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataSepaDebit $sepa_debit;

    public stdClass $sequra;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataSofort $sofort;

    public stdClass $sunbit;

    public stdClass $swish;

    public stdClass $twint;

    #[Required]
    public Type105 $type;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataUpi $upi;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodDataUsBankAccount $us_bank_account;

    public stdClass $wechat_pay;

    public stdClass $zip;
}
