<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPaymentMethodConfigurationsBody extends DTO
{
    public PostPaymentMethodConfigurationsBodyAcssDebit $acss_debit;

    public PostPaymentMethodConfigurationsBodyAffirm $affirm;

    public PostPaymentMethodConfigurationsBodyAfterpayClearpay $afterpay_clearpay;

    public PostPaymentMethodConfigurationsBodyAlipay $alipay;

    public PostPaymentMethodConfigurationsBodyAlma $alma;

    public PostPaymentMethodConfigurationsBodyAmazonPay $amazon_pay;

    public PostPaymentMethodConfigurationsBodyApplePay $apple_pay;

    public PostPaymentMethodConfigurationsBodyApplePayLater $apple_pay_later;

    public PostPaymentMethodConfigurationsBodyAuBecsDebit $au_becs_debit;

    public PostPaymentMethodConfigurationsBodyBacsDebit $bacs_debit;

    public PostPaymentMethodConfigurationsBodyBancontact $bancontact;

    public PostPaymentMethodConfigurationsBodyBillie $billie;

    public PostPaymentMethodConfigurationsBodyBizum $bizum;

    public PostPaymentMethodConfigurationsBodyBlik $blik;

    public PostPaymentMethodConfigurationsBodyBoleto $boleto;

    public PostPaymentMethodConfigurationsBodyCard $card;

    public PostPaymentMethodConfigurationsBodyCartesBancaires $cartes_bancaires;

    public PostPaymentMethodConfigurationsBodyCashapp $cashapp;

    public PostPaymentMethodConfigurationsBodyCrypto $crypto;

    public PostPaymentMethodConfigurationsBodyCustomerBalance $customer_balance;

    public PostPaymentMethodConfigurationsBodyEps $eps;

    public StringMap $expand;

    public PostPaymentMethodConfigurationsBodyFpx $fpx;

    public PostPaymentMethodConfigurationsBodyFrMealVoucherConecs $fr_meal_voucher_conecs;

    public PostPaymentMethodConfigurationsBodyGiropay $giropay;

    public PostPaymentMethodConfigurationsBodyGooglePay $google_pay;

    public PostPaymentMethodConfigurationsBodyGrabpay $grabpay;

    public PostPaymentMethodConfigurationsBodyIdeal $ideal;

    public PostPaymentMethodConfigurationsBodyJcb $jcb;

    public PostPaymentMethodConfigurationsBodyKakaoPay $kakao_pay;

    public PostPaymentMethodConfigurationsBodyKlarna $klarna;

    public PostPaymentMethodConfigurationsBodyKonbini $konbini;

    public PostPaymentMethodConfigurationsBodyKrCard $kr_card;

    public PostPaymentMethodConfigurationsBodyLink $link;

    public PostPaymentMethodConfigurationsBodyMbWay $mb_way;

    public PostPaymentMethodConfigurationsBodyMobilepay $mobilepay;

    public PostPaymentMethodConfigurationsBodyMultibanco $multibanco;

    #[Length(max: 100)]
    public string $name;

    public PostPaymentMethodConfigurationsBodyNaverPay $naver_pay;

    public PostPaymentMethodConfigurationsBodyNzBankAccount $nz_bank_account;

    public PostPaymentMethodConfigurationsBodyOxxo $oxxo;

    public PostPaymentMethodConfigurationsBodyP24 $p24;

    #[Length(max: 100)]
    public string $parent;

    public PostPaymentMethodConfigurationsBodyPayByBank $pay_by_bank;

    public PostPaymentMethodConfigurationsBodyPayco $payco;

    public PostPaymentMethodConfigurationsBodyPaynow $paynow;

    public PostPaymentMethodConfigurationsBodyPaypal $paypal;

    public PostPaymentMethodConfigurationsBodyPaypay $paypay;

    public PostPaymentMethodConfigurationsBodyPayto $payto;

    public PostPaymentMethodConfigurationsBodyPix $pix;

    public PostPaymentMethodConfigurationsBodyPromptpay $promptpay;

    public PostPaymentMethodConfigurationsBodyRevolutPay $revolut_pay;

    public PostPaymentMethodConfigurationsBodySamsungPay $samsung_pay;

    public PostPaymentMethodConfigurationsBodySatispay $satispay;

    public PostPaymentMethodConfigurationsBodyScalapay $scalapay;

    public PostPaymentMethodConfigurationsBodySepaDebit $sepa_debit;

    public PostPaymentMethodConfigurationsBodySequra $sequra;

    public PostPaymentMethodConfigurationsBodySofort $sofort;

    public PostPaymentMethodConfigurationsBodySunbit $sunbit;

    public PostPaymentMethodConfigurationsBodySwish $swish;

    public PostPaymentMethodConfigurationsBodyTwint $twint;

    public PostPaymentMethodConfigurationsBodyUpi $upi;

    public PostPaymentMethodConfigurationsBodyUsBankAccount $us_bank_account;

    public PostPaymentMethodConfigurationsBodyWechatPay $wechat_pay;

    public PostPaymentMethodConfigurationsBodyZip $zip;
}
