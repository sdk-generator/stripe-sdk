<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPaymentMethodConfigurationsConfigurationBody extends DTO
{
    public PostPaymentMethodConfigurationsConfigurationBodyAcssDebit $acss_debit;

    public bool $active;

    public PostPaymentMethodConfigurationsConfigurationBodyAffirm $affirm;

    public PostPaymentMethodConfigurationsConfigurationBodyAfterpayClearpay $afterpay_clearpay;

    public PostPaymentMethodConfigurationsConfigurationBodyAlipay $alipay;

    public PostPaymentMethodConfigurationsConfigurationBodyAlma $alma;

    public PostPaymentMethodConfigurationsConfigurationBodyAmazonPay $amazon_pay;

    public PostPaymentMethodConfigurationsConfigurationBodyApplePay $apple_pay;

    public PostPaymentMethodConfigurationsConfigurationBodyApplePayLater $apple_pay_later;

    public PostPaymentMethodConfigurationsConfigurationBodyAuBecsDebit $au_becs_debit;

    public PostPaymentMethodConfigurationsConfigurationBodyBacsDebit $bacs_debit;

    public PostPaymentMethodConfigurationsConfigurationBodyBancontact $bancontact;

    public PostPaymentMethodConfigurationsConfigurationBodyBillie $billie;

    public PostPaymentMethodConfigurationsConfigurationBodyBizum $bizum;

    public PostPaymentMethodConfigurationsConfigurationBodyBlik $blik;

    public PostPaymentMethodConfigurationsConfigurationBodyBoleto $boleto;

    public PostPaymentMethodConfigurationsConfigurationBodyCard $card;

    public PostPaymentMethodConfigurationsConfigurationBodyCartesBancaires $cartes_bancaires;

    public PostPaymentMethodConfigurationsConfigurationBodyCashapp $cashapp;

    public PostPaymentMethodConfigurationsConfigurationBodyCrypto $crypto;

    public PostPaymentMethodConfigurationsConfigurationBodyCustomerBalance $customer_balance;

    public PostPaymentMethodConfigurationsConfigurationBodyEps $eps;

    public StringMap $expand;

    public PostPaymentMethodConfigurationsConfigurationBodyFpx $fpx;

    public PostPaymentMethodConfigurationsConfigurationBodyFrMealVoucherConecs $fr_meal_voucher_conecs;

    public PostPaymentMethodConfigurationsConfigurationBodyGiropay $giropay;

    public PostPaymentMethodConfigurationsConfigurationBodyGooglePay $google_pay;

    public PostPaymentMethodConfigurationsConfigurationBodyGrabpay $grabpay;

    public PostPaymentMethodConfigurationsConfigurationBodyIdeal $ideal;

    public PostPaymentMethodConfigurationsConfigurationBodyJcb $jcb;

    public PostPaymentMethodConfigurationsConfigurationBodyKakaoPay $kakao_pay;

    public PostPaymentMethodConfigurationsConfigurationBodyKlarna $klarna;

    public PostPaymentMethodConfigurationsConfigurationBodyKonbini $konbini;

    public PostPaymentMethodConfigurationsConfigurationBodyKrCard $kr_card;

    public PostPaymentMethodConfigurationsConfigurationBodyLink $link;

    public PostPaymentMethodConfigurationsConfigurationBodyMbWay $mb_way;

    public PostPaymentMethodConfigurationsConfigurationBodyMobilepay $mobilepay;

    public PostPaymentMethodConfigurationsConfigurationBodyMultibanco $multibanco;

    #[Length(max: 100)]
    public string $name;

    public PostPaymentMethodConfigurationsConfigurationBodyNaverPay $naver_pay;

    public PostPaymentMethodConfigurationsConfigurationBodyNzBankAccount $nz_bank_account;

    public PostPaymentMethodConfigurationsConfigurationBodyOxxo $oxxo;

    public PostPaymentMethodConfigurationsConfigurationBodyP24 $p24;

    public PostPaymentMethodConfigurationsConfigurationBodyPayByBank $pay_by_bank;

    public PostPaymentMethodConfigurationsConfigurationBodyPayco $payco;

    public PostPaymentMethodConfigurationsConfigurationBodyPaynow $paynow;

    public PostPaymentMethodConfigurationsConfigurationBodyPaypal $paypal;

    public PostPaymentMethodConfigurationsConfigurationBodyPaypay $paypay;

    public PostPaymentMethodConfigurationsConfigurationBodyPayto $payto;

    public PostPaymentMethodConfigurationsConfigurationBodyPix $pix;

    public PostPaymentMethodConfigurationsConfigurationBodyPromptpay $promptpay;

    public PostPaymentMethodConfigurationsConfigurationBodyRevolutPay $revolut_pay;

    public PostPaymentMethodConfigurationsConfigurationBodySamsungPay $samsung_pay;

    public PostPaymentMethodConfigurationsConfigurationBodySatispay $satispay;

    public PostPaymentMethodConfigurationsConfigurationBodyScalapay $scalapay;

    public PostPaymentMethodConfigurationsConfigurationBodySepaDebit $sepa_debit;

    public PostPaymentMethodConfigurationsConfigurationBodySequra $sequra;

    public PostPaymentMethodConfigurationsConfigurationBodySofort $sofort;

    public PostPaymentMethodConfigurationsConfigurationBodySunbit $sunbit;

    public PostPaymentMethodConfigurationsConfigurationBodySwish $swish;

    public PostPaymentMethodConfigurationsConfigurationBodyTwint $twint;

    public PostPaymentMethodConfigurationsConfigurationBodyUpi $upi;

    public PostPaymentMethodConfigurationsConfigurationBodyUsBankAccount $us_bank_account;

    public PostPaymentMethodConfigurationsConfigurationBodyWechatPay $wechat_pay;

    public PostPaymentMethodConfigurationsConfigurationBodyZip $zip;
}
