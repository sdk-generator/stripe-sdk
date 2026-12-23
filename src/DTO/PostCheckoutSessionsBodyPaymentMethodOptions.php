<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsBodyPaymentMethodOptions extends DTO
{
    public PostCheckoutSessionsBodyPaymentMethodOptionsAcssDebit $acss_debit;

    public PostCheckoutSessionsBodyPaymentMethodOptionsAffirm $affirm;

    public PostCheckoutSessionsBodyPaymentMethodOptionsAfterpayClearpay $afterpay_clearpay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsAlipay $alipay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsAlma $alma;

    public PostCheckoutSessionsBodyPaymentMethodOptionsAmazonPay $amazon_pay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsAuBecsDebit $au_becs_debit;

    public PostCheckoutSessionsBodyPaymentMethodOptionsBacsDebit $bacs_debit;

    public PostCheckoutSessionsBodyPaymentMethodOptionsBancontact $bancontact;

    public PostCheckoutSessionsBodyPaymentMethodOptionsBillie $billie;

    public PostCheckoutSessionsBodyPaymentMethodOptionsBlik $blik;

    public PostCheckoutSessionsBodyPaymentMethodOptionsBoleto $boleto;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCard $card;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCashapp $cashapp;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCrypto $crypto;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCustomerBalance $customer_balance;

    public PostCheckoutSessionsBodyPaymentMethodOptionsDemoPay $demo_pay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsEps $eps;

    public PostCheckoutSessionsBodyPaymentMethodOptionsFpx $fpx;

    public PostCheckoutSessionsBodyPaymentMethodOptionsGiropay $giropay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsGrabpay $grabpay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsIdeal $ideal;

    public PostCheckoutSessionsBodyPaymentMethodOptionsKakaoPay $kakao_pay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsKlarna $klarna;

    public PostCheckoutSessionsBodyPaymentMethodOptionsKonbini $konbini;

    public PostCheckoutSessionsBodyPaymentMethodOptionsKrCard $kr_card;

    public PostCheckoutSessionsBodyPaymentMethodOptionsLink $link;

    public PostCheckoutSessionsBodyPaymentMethodOptionsMobilepay $mobilepay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsMultibanco $multibanco;

    public PostCheckoutSessionsBodyPaymentMethodOptionsNaverPay $naver_pay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsOxxo $oxxo;

    public PostCheckoutSessionsBodyPaymentMethodOptionsP24 $p24;

    public stdClass $pay_by_bank;

    public PostCheckoutSessionsBodyPaymentMethodOptionsPayco $payco;

    public PostCheckoutSessionsBodyPaymentMethodOptionsPaynow $paynow;

    public PostCheckoutSessionsBodyPaymentMethodOptionsPaypal $paypal;

    public PostCheckoutSessionsBodyPaymentMethodOptionsPayto $payto;

    public PostCheckoutSessionsBodyPaymentMethodOptionsPix $pix;

    public PostCheckoutSessionsBodyPaymentMethodOptionsRevolutPay $revolut_pay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsSamsungPay $samsung_pay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsSatispay $satispay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsScalapay $scalapay;

    public PostCheckoutSessionsBodyPaymentMethodOptionsSepaDebit $sepa_debit;

    public PostCheckoutSessionsBodyPaymentMethodOptionsSequra $sequra;

    public PostCheckoutSessionsBodyPaymentMethodOptionsSofort $sofort;

    public PostCheckoutSessionsBodyPaymentMethodOptionsSunbit $sunbit;

    public PostCheckoutSessionsBodyPaymentMethodOptionsSwish $swish;

    public PostCheckoutSessionsBodyPaymentMethodOptionsTwint $twint;

    public PostCheckoutSessionsBodyPaymentMethodOptionsUpi $upi;

    public PostCheckoutSessionsBodyPaymentMethodOptionsUsBankAccount $us_bank_account;

    public PostCheckoutSessionsBodyPaymentMethodOptionsWechatPay $wechat_pay;
}
