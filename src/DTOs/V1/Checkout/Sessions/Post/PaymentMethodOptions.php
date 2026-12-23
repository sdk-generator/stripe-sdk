<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\{
    AcssDebit, Affirm, AfterpayClearpay, Alipay, Alma, AmazonPay, AuBecsDebit, BacsDebit, Bancontact, Billie, Blik,
    Boleto, Card, Cashapp, Crypto, CustomerBalance, DemoPay, Eps, Fpx, Giropay, Grabpay, Ideal, KakaoPay, Klarna,
    Konbini, KrCard, Link, Mobilepay, Multibanco, NaverPay, Oxxo, P24, Payco, Paynow, Paypal, Payto, Pix, RevolutPay,
    SamsungPay, Satispay, Scalapay, SepaDebit, Sequra, Sofort, Sunbit, Swish, Twint, Upi, UsBankAccount, WechatPay
};

final class PaymentMethodOptions extends DTO
{
    public AcssDebit $acss_debit;

    public Affirm $affirm;

    public AfterpayClearpay $afterpay_clearpay;

    public Alipay $alipay;

    public Alma $alma;

    public AmazonPay $amazon_pay;

    public AuBecsDebit $au_becs_debit;

    public BacsDebit $bacs_debit;

    public Bancontact $bancontact;

    public Billie $billie;

    public Blik $blik;

    public Boleto $boleto;

    public Card $card;

    public Cashapp $cashapp;

    public Crypto $crypto;

    public CustomerBalance $customer_balance;

    public DemoPay $demo_pay;

    public Eps $eps;

    public Fpx $fpx;

    public Giropay $giropay;

    public Grabpay $grabpay;

    public Ideal $ideal;

    public KakaoPay $kakao_pay;

    public Klarna $klarna;

    public Konbini $konbini;

    public KrCard $kr_card;

    public Link $link;

    public Mobilepay $mobilepay;

    public Multibanco $multibanco;

    public NaverPay $naver_pay;

    public Oxxo $oxxo;

    public P24 $p24;

    public stdClass $pay_by_bank;

    public Payco $payco;

    public Paynow $paynow;

    public Paypal $paypal;

    public Payto $payto;

    public Pix $pix;

    public RevolutPay $revolut_pay;

    public SamsungPay $samsung_pay;

    public Satispay $satispay;

    public Scalapay $scalapay;

    public SepaDebit $sepa_debit;

    public Sequra $sequra;

    public Sofort $sofort;

    public Sunbit $sunbit;

    public Swish $swish;

    public Twint $twint;

    public Upi $upi;

    public UsBankAccount $us_bank_account;

    public WechatPay $wechat_pay;
}
