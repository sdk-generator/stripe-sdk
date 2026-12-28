<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{CardAllowRedisplay, ConfirmationTokensResourcePaymentMethodPreviewType};

final class PaymentMethod extends DTO
{
    public PaymentMethodAcssDebit $acss_debit;

    public stdClass $affirm;

    public stdClass $afterpay_clearpay;

    public stdClass $alipay;

    public CardAllowRedisplay $allow_redisplay;

    public stdClass $alma;

    public stdClass $amazon_pay;

    public PaymentMethodAuBecsDebit $au_becs_debit;

    public PaymentMethodBacsDebit $bacs_debit;

    public stdClass $bancontact;

    public stdClass $billie;

    #[Required]
    public BillingDetails $billing_details;

    public PaymentMethodBizum $bizum;

    public PaymentMethodBlik $blik;

    public PaymentMethodBoleto $boleto;

    public PaymentMethodCard $card;

    public PaymentMethodCardPresent $card_present;

    public PaymentMethodCashapp $cashapp;

    #[Required]
    public int $created;

    public stdClass $crypto;

    public PaymentMethodCustom $custom;

    public string|Customer|null $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    public stdClass $customer_balance;

    public PaymentMethodEps $eps;

    public PaymentMethodFpx $fpx;

    public stdClass $giropay;

    public stdClass $grabpay;

    #[Required, Length(max: 5000)]
    public string $id;

    public PaymentMethodIdeal $ideal;

    public PaymentMethodInteracPresent $interac_present;

    public stdClass $kakao_pay;

    public PaymentMethodKlarna $klarna;

    public stdClass $konbini;

    public PaymentMethodKrCard $kr_card;

    public PaymentMethodLink $link;

    #[Required]
    public bool $livemode;

    public stdClass $mb_way;

    public ?StringMap $metadata;

    public stdClass $mobilepay;

    public stdClass $multibanco;

    public PaymentMethodNaverPay $naver_pay;

    public PaymentMethodNzBankAccount $nz_bank_account;

    #[Wire('object')]
    public const string OBJECT = 'payment_method';

    public stdClass $oxxo;

    public PaymentMethodP24 $p24;

    public stdClass $pay_by_bank;

    public stdClass $payco;

    public stdClass $paynow;

    public PaymentMethodPaypal $paypal;

    public stdClass $paypay;

    public PaymentMethodPayto $payto;

    public PaymentMethodPix $pix;

    public stdClass $promptpay;

    public RadarRadarOptions $radar_options;

    public stdClass $revolut_pay;

    public stdClass $samsung_pay;

    public stdClass $satispay;

    public stdClass $scalapay;

    public PaymentMethodSepaDebit $sepa_debit;

    public stdClass $sequra;

    public PaymentMethodSofort $sofort;

    public stdClass $sunbit;

    public stdClass $swish;

    public stdClass $twint;

    #[Required]
    public ConfirmationTokensResourcePaymentMethodPreviewType $type;

    public PaymentMethodUpi $upi;

    public PaymentMethodUsBankAccount $us_bank_account;

    public stdClass $wechat_pay;

    public stdClass $zip;
}
