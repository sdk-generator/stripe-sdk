<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{AllowRedisplay, Type110};

final class PostSetupIntentsBodyPaymentMethodData extends DTO
{
    public PostSetupIntentsBodyPaymentMethodDataAcssDebit $acss_debit;

    public stdClass $affirm;

    public stdClass $afterpay_clearpay;

    public stdClass $alipay;

    public AllowRedisplay $allow_redisplay;

    public stdClass $alma;

    public stdClass $amazon_pay;

    public PostSetupIntentsBodyPaymentMethodDataAuBecsDebit $au_becs_debit;

    public PostSetupIntentsBodyPaymentMethodDataBacsDebit $bacs_debit;

    public stdClass $bancontact;

    public stdClass $billie;

    public PostSetupIntentsBodyPaymentMethodDataBillingDetails $billing_details;

    public stdClass $bizum;

    public stdClass $blik;

    public PostSetupIntentsBodyPaymentMethodDataBoleto $boleto;

    public stdClass $cashapp;

    public stdClass $crypto;

    public stdClass $customer_balance;

    public PostSetupIntentsBodyPaymentMethodDataEps $eps;

    public PostSetupIntentsBodyPaymentMethodDataFpx $fpx;

    public stdClass $giropay;

    public stdClass $grabpay;

    public PostSetupIntentsBodyPaymentMethodDataIdeal $ideal;

    public stdClass $interac_present;

    public stdClass $kakao_pay;

    public PostSetupIntentsBodyPaymentMethodDataKlarna $klarna;

    public stdClass $konbini;

    public stdClass $kr_card;

    public stdClass $link;

    public stdClass $mb_way;

    public StringMap $metadata;

    public stdClass $mobilepay;

    public stdClass $multibanco;

    public PostSetupIntentsBodyPaymentMethodDataNaverPay $naver_pay;

    public PostSetupIntentsBodyPaymentMethodDataNzBankAccount $nz_bank_account;

    public stdClass $oxxo;

    public PostSetupIntentsBodyPaymentMethodDataP24 $p24;

    public stdClass $pay_by_bank;

    public stdClass $payco;

    public stdClass $paynow;

    public stdClass $paypal;

    public stdClass $paypay;

    public PostSetupIntentsBodyPaymentMethodDataPayto $payto;

    public stdClass $pix;

    public stdClass $promptpay;

    public PostSetupIntentsBodyPaymentMethodDataRadarOptions $radar_options;

    public stdClass $revolut_pay;

    public stdClass $samsung_pay;

    public stdClass $satispay;

    public stdClass $scalapay;

    public PostSetupIntentsBodyPaymentMethodDataSepaDebit $sepa_debit;

    public stdClass $sequra;

    public PostSetupIntentsBodyPaymentMethodDataSofort $sofort;

    public stdClass $sunbit;

    public stdClass $swish;

    public stdClass $twint;

    #[Required]
    public Type110 $type;

    public PostSetupIntentsBodyPaymentMethodDataUpi $upi;

    public PostSetupIntentsBodyPaymentMethodDataUsBankAccount $us_bank_account;

    public stdClass $wechat_pay;

    public stdClass $zip;
}
