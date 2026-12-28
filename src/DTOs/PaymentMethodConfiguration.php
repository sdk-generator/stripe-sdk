<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PaymentMethodConfiguration extends DTO
{
    public PaymentMethodConfigResourcePaymentMethodProperties $acss_debit;

    #[Required]
    public bool $active;

    public PaymentMethodConfigResourcePaymentMethodProperties $affirm;

    public PaymentMethodConfigResourcePaymentMethodProperties $afterpay_clearpay;

    public PaymentMethodConfigResourcePaymentMethodProperties $alipay;

    public PaymentMethodConfigResourcePaymentMethodProperties $alma;

    public PaymentMethodConfigResourcePaymentMethodProperties $amazon_pay;

    public PaymentMethodConfigResourcePaymentMethodProperties $apple_pay;

    #[Length(max: 5000), NullableField]
    public ?string $application;

    public PaymentMethodConfigResourcePaymentMethodProperties $au_becs_debit;

    public PaymentMethodConfigResourcePaymentMethodProperties $bacs_debit;

    public PaymentMethodConfigResourcePaymentMethodProperties $bancontact;

    public PaymentMethodConfigResourcePaymentMethodProperties $billie;

    public PaymentMethodConfigResourcePaymentMethodProperties $bizum;

    public PaymentMethodConfigResourcePaymentMethodProperties $blik;

    public PaymentMethodConfigResourcePaymentMethodProperties $boleto;

    public PaymentMethodConfigResourcePaymentMethodProperties $card;

    public PaymentMethodConfigResourcePaymentMethodProperties $cartes_bancaires;

    public PaymentMethodConfigResourcePaymentMethodProperties $cashapp;

    public PaymentMethodConfigResourcePaymentMethodProperties $crypto;

    public PaymentMethodConfigResourcePaymentMethodProperties $customer_balance;

    public PaymentMethodConfigResourcePaymentMethodProperties $eps;

    public PaymentMethodConfigResourcePaymentMethodProperties $fpx;

    public PaymentMethodConfigResourcePaymentMethodProperties $giropay;

    public PaymentMethodConfigResourcePaymentMethodProperties $google_pay;

    public PaymentMethodConfigResourcePaymentMethodProperties $grabpay;

    #[Required, Length(max: 5000)]
    public string $id;

    public PaymentMethodConfigResourcePaymentMethodProperties $ideal;

    #[Required]
    public bool $is_default;

    public PaymentMethodConfigResourcePaymentMethodProperties $jcb;

    public PaymentMethodConfigResourcePaymentMethodProperties $kakao_pay;

    public PaymentMethodConfigResourcePaymentMethodProperties $klarna;

    public PaymentMethodConfigResourcePaymentMethodProperties $konbini;

    public PaymentMethodConfigResourcePaymentMethodProperties $kr_card;

    public PaymentMethodConfigResourcePaymentMethodProperties $link;

    #[Required]
    public bool $livemode;

    public PaymentMethodConfigResourcePaymentMethodProperties $mb_way;

    public PaymentMethodConfigResourcePaymentMethodProperties $mobilepay;

    public PaymentMethodConfigResourcePaymentMethodProperties $multibanco;

    #[Required, Length(max: 5000)]
    public string $name;

    public PaymentMethodConfigResourcePaymentMethodProperties $naver_pay;

    public PaymentMethodConfigResourcePaymentMethodProperties $nz_bank_account;

    #[Wire('object')]
    public const string OBJECT = 'payment_method_configuration';

    public PaymentMethodConfigResourcePaymentMethodProperties $oxxo;

    public PaymentMethodConfigResourcePaymentMethodProperties $p24;

    #[Length(max: 5000), NullableField]
    public ?string $parent;

    public PaymentMethodConfigResourcePaymentMethodProperties $pay_by_bank;

    public PaymentMethodConfigResourcePaymentMethodProperties $payco;

    public PaymentMethodConfigResourcePaymentMethodProperties $paynow;

    public PaymentMethodConfigResourcePaymentMethodProperties $paypal;

    public PaymentMethodConfigResourcePaymentMethodProperties $paypay;

    public PaymentMethodConfigResourcePaymentMethodProperties $payto;

    public PaymentMethodConfigResourcePaymentMethodProperties $pix;

    public PaymentMethodConfigResourcePaymentMethodProperties $promptpay;

    public PaymentMethodConfigResourcePaymentMethodProperties $revolut_pay;

    public PaymentMethodConfigResourcePaymentMethodProperties $samsung_pay;

    public PaymentMethodConfigResourcePaymentMethodProperties $satispay;

    public PaymentMethodConfigResourcePaymentMethodProperties $scalapay;

    public PaymentMethodConfigResourcePaymentMethodProperties $sepa_debit;

    public PaymentMethodConfigResourcePaymentMethodProperties $sequra;

    public PaymentMethodConfigResourcePaymentMethodProperties $sofort;

    public PaymentMethodConfigResourcePaymentMethodProperties $sunbit;

    public PaymentMethodConfigResourcePaymentMethodProperties $swish;

    public PaymentMethodConfigResourcePaymentMethodProperties $twint;

    public PaymentMethodConfigResourcePaymentMethodProperties $upi;

    public PaymentMethodConfigResourcePaymentMethodProperties $us_bank_account;

    public PaymentMethodConfigResourcePaymentMethodProperties $wechat_pay;

    public PaymentMethodConfigResourcePaymentMethodProperties $zip;
}
