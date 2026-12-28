<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PaymentMethods\Post\{
    AcssDebit, AuBecsDebit, BacsDebit, BillingDetails, Boleto, Custom, Eps, Fpx, Ideal, Klarna, NaverPay, NzBankAccount,
    P24, Payto, RadarOptions, SepaDebit, Sofort, Upi, UsBankAccount
};
use \StripeSDK\Enums\CardAllowRedisplay;
use \StripeSDK\Enums\V1\PaymentMethods\PostType;

final class Post extends DTO
{
    public AcssDebit $acss_debit;

    public stdClass $affirm;

    public stdClass $afterpay_clearpay;

    public stdClass $alipay;

    public CardAllowRedisplay $allow_redisplay;

    public stdClass $alma;

    public stdClass $amazon_pay;

    public AuBecsDebit $au_becs_debit;

    public BacsDebit $bacs_debit;

    public stdClass $bancontact;

    public stdClass $billie;

    public BillingDetails $billing_details;

    public stdClass $bizum;

    public stdClass $blik;

    public Boleto $boleto;

    public stdClass $card;

    public stdClass $cashapp;

    public stdClass $crypto;

    public Custom $custom;

    #[Length(max: 5000)]
    public string $customer;

    public stdClass $customer_balance;

    public Eps $eps;

    public StringMap $expand;

    public Fpx $fpx;

    public stdClass $giropay;

    public stdClass $grabpay;

    public Ideal $ideal;

    public stdClass $interac_present;

    public stdClass $kakao_pay;

    public Klarna $klarna;

    public stdClass $konbini;

    public stdClass $kr_card;

    public stdClass $link;

    public stdClass $mb_way;

    public StringMap $metadata;

    public stdClass $mobilepay;

    public stdClass $multibanco;

    public NaverPay $naver_pay;

    public NzBankAccount $nz_bank_account;

    public stdClass $oxxo;

    public P24 $p24;

    public stdClass $pay_by_bank;

    public stdClass $payco;

    #[Length(max: 5000)]
    public string $payment_method;

    public stdClass $paynow;

    public stdClass $paypal;

    public stdClass $paypay;

    public Payto $payto;

    public stdClass $pix;

    public stdClass $promptpay;

    public RadarOptions $radar_options;

    public stdClass $revolut_pay;

    public stdClass $samsung_pay;

    public stdClass $satispay;

    public stdClass $scalapay;

    public SepaDebit $sepa_debit;

    public stdClass $sequra;

    public Sofort $sofort;

    public stdClass $sunbit;

    public stdClass $swish;

    public stdClass $twint;

    public PostType $type;

    public Upi $upi;

    public UsBankAccount $us_bank_account;

    public stdClass $wechat_pay;

    public stdClass $zip;
}
