<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post\{
    AcssDebit, Affirm, AfterpayClearpay, Alipay, Alma, AmazonPay, ApplePay, ApplePayLater, AuBecsDebit, BacsDebit,
    Bancontact, Billie, Bizum, Blik, Boleto, Card, CartesBancaires, Cashapp, Crypto, CustomerBalance, Eps, Fpx,
    FrMealVoucherConecs, Giropay, GooglePay, Grabpay, Ideal, Jcb, KakaoPay, Klarna, Konbini, KrCard, Link, MbWay,
    Mobilepay, Multibanco, NaverPay, NzBankAccount, Oxxo, P24, PayByBank, Payco, Paynow, Paypal, Paypay, Payto, Pix,
    Promptpay, RevolutPay, SamsungPay, Satispay, Scalapay, SepaDebit, Sequra, Sofort, Sunbit, Swish, Twint, Upi,
    UsBankAccount, WechatPay, Zip
};

final class Post extends DTO
{
    public AcssDebit $acss_debit;

    public bool $active;

    public Affirm $affirm;

    public AfterpayClearpay $afterpay_clearpay;

    public Alipay $alipay;

    public Alma $alma;

    public AmazonPay $amazon_pay;

    public ApplePay $apple_pay;

    public ApplePayLater $apple_pay_later;

    public AuBecsDebit $au_becs_debit;

    public BacsDebit $bacs_debit;

    public Bancontact $bancontact;

    public Billie $billie;

    public Bizum $bizum;

    public Blik $blik;

    public Boleto $boleto;

    public Card $card;

    public CartesBancaires $cartes_bancaires;

    public Cashapp $cashapp;

    public Crypto $crypto;

    public CustomerBalance $customer_balance;

    public Eps $eps;

    public StringMap $expand;

    public Fpx $fpx;

    public FrMealVoucherConecs $fr_meal_voucher_conecs;

    public Giropay $giropay;

    public GooglePay $google_pay;

    public Grabpay $grabpay;

    public Ideal $ideal;

    public Jcb $jcb;

    public KakaoPay $kakao_pay;

    public Klarna $klarna;

    public Konbini $konbini;

    public KrCard $kr_card;

    public Link $link;

    public MbWay $mb_way;

    public Mobilepay $mobilepay;

    public Multibanco $multibanco;

    #[Length(max: 100)]
    public string $name;

    public NaverPay $naver_pay;

    public NzBankAccount $nz_bank_account;

    public Oxxo $oxxo;

    public P24 $p24;

    public PayByBank $pay_by_bank;

    public Payco $payco;

    public Paynow $paynow;

    public Paypal $paypal;

    public Paypay $paypay;

    public Payto $payto;

    public Pix $pix;

    public Promptpay $promptpay;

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

    public Zip $zip;
}
