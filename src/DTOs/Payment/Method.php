<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Payment;

/**
 * PaymentMethod
 *
 * PaymentMethod objects represent your customer's payment instruments.
 * You can use them with [PaymentIntents](https://docs.stripe.com/payments/payment-intents) to collect payments or save them to
 * Customer objects to store instrument details for future payments.
 *
 * Related guides: [Payment Methods](https://docs.stripe.com/payments/payment-methods) and [More Payment Scenarios](https://docs.stripe.com/payments/more-payment-scenarios).
 */
final class Method extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'billing_details',
        'created',
        'id',
        'livemode',
        'object',
        'type',
    ];

    protected const array VALIDATION = [
        'customer_account' => [
            'maxLength' => 5000,
        ],
        'id' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\Payment\MethodAcssDebit $acss_debit;
    public \stdClass $affirm;
    public \stdClass $afterpay_clearpay;
    public \stdClass $alipay;
    /**
     * This field indicates whether this payment method can be shown again to its customer in a checkout flow. Stripe products such as Checkout and Elements use this field to determine whether a payment method can be shown as a saved payment method in a checkout flow. The field defaults to “unspecified”.
     */
    public \StripeSDK\Enums\AllowRedisplayEnum $allow_redisplay;
    public \stdClass $alma;
    public \stdClass $amazon_pay;
    public \StripeSDK\DTOs\Payment\MethodAuBecsDebit $au_becs_debit;
    public \StripeSDK\DTOs\Payment\MethodBacsDebit $bacs_debit;
    public \stdClass $bancontact;
    public \stdClass $billie;
    public \StripeSDK\DTOs\Billing\Details $billing_details;
    public \StripeSDK\DTOs\Payment\MethodBizum $bizum;
    public \StripeSDK\DTOs\Payment\MethodBlik $blik;
    public \StripeSDK\DTOs\Payment\MethodBoleto $boleto;
    public \StripeSDK\DTOs\Payment\MethodCard $card;
    public \StripeSDK\DTOs\Payment\MethodCardPresent $card_present;
    public \StripeSDK\DTOs\Payment\MethodCashapp $cashapp;
    /**
     * Time at which the object was created. Measured in seconds since the Unix epoch.
     * Format: unix-time
     */
    public int $created;
    public \stdClass $crypto;
    public \StripeSDK\DTOs\Payment\MethodCustom $custom;
    /**
     * The ID of the Customer to which this PaymentMethod is saved. This will not be set when the PaymentMethod has not been saved to a Customer.
     */
    public ?\StripeSDK\DTOs\Payment\Method\CustomerDTO $customer;
    public ?string $customer_account {
        set {
            $this->assigning('customer_account', $value);
            $this->customer_account = $value;
        }
    }
    public \stdClass $customer_balance;
    public \StripeSDK\DTOs\Payment\MethodEps $eps;
    public \StripeSDK\DTOs\Payment\MethodFpx $fpx;
    public \stdClass $giropay;
    public \stdClass $grabpay;
    /**
     * Unique identifier for the object.
     */
    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public \StripeSDK\DTOs\Payment\MethodIdeal $ideal;
    public \StripeSDK\DTOs\Payment\MethodInteracPresent $interac_present;
    public \stdClass $kakao_pay;
    public \StripeSDK\DTOs\Payment\MethodKlarna $klarna;
    public \stdClass $konbini;
    public \StripeSDK\DTOs\Payment\MethodKrCard $kr_card;
    public \StripeSDK\DTOs\Payment\MethodLink $link;
    /**
     * If the object exists in live mode, the value is `true`. If the object exists in test mode, the value is `false`.
     */
    public bool $livemode;
    public \stdClass $mb_way;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format.
     */
    public ?\StripeSDK\DTOs\Payment\Method\MetadataMap $metadata;
    public \stdClass $mobilepay;
    public \stdClass $multibanco;
    public \StripeSDK\DTOs\Payment\MethodNaverPay $naver_pay;
    public \StripeSDK\DTOs\Payment\MethodNzBankAccount $nz_bank_account;
    /**
     * String representing the object's type. Objects of the same type share the same value.
     */
    public \StripeSDK\Enums\Object\PaymentMethodEnum $object;
    public \stdClass $oxxo;
    public \StripeSDK\DTOs\Payment\MethodP24 $p24;
    public \stdClass $pay_by_bank;
    public \stdClass $payco;
    public \stdClass $paynow;
    public \StripeSDK\DTOs\Payment\MethodPaypal $paypal;
    public \stdClass $paypay;
    public \StripeSDK\DTOs\Payment\MethodPayto $payto;
    public \StripeSDK\DTOs\Payment\MethodPix $pix;
    public \stdClass $promptpay;
    public \StripeSDK\DTOs\Radar\RadarOptions $radar_options;
    public \stdClass $revolut_pay;
    public \stdClass $samsung_pay;
    public \stdClass $satispay;
    public \stdClass $scalapay;
    public \StripeSDK\DTOs\Payment\MethodSepaDebit $sepa_debit;
    public \stdClass $sequra;
    public \StripeSDK\DTOs\Payment\MethodSofort $sofort;
    public \stdClass $sunbit;
    public \stdClass $swish;
    public \stdClass $twint;
    /**
     * The type of the PaymentMethod. An additional hash is included on the PaymentMethod with a name matching this value. It contains additional information specific to the PaymentMethod type.
     */
    public \StripeSDK\Enums\Type\MethodPreviewEnum $type;
    public \StripeSDK\DTOs\Payment\MethodUpi $upi;
    public \StripeSDK\DTOs\Payment\MethodUsBankAccount $us_bank_account;
    public \stdClass $wechat_pay;
    public \stdClass $zip;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'acss_debit' => $value instanceof \stdClass ? $this->acss_debit = new \StripeSDK\DTOs\Payment\MethodAcssDebit($value) : parent::assignMember($name, $value),
            'allow_redisplay' => is_string($value) ? $this->allow_redisplay = \StripeSDK\Enums\AllowRedisplayEnum::from($value) : parent::assignMember($name, $value),
            'au_becs_debit' => $value instanceof \stdClass ? $this->au_becs_debit = new \StripeSDK\DTOs\Payment\MethodAuBecsDebit($value) : parent::assignMember($name, $value),
            'bacs_debit' => $value instanceof \stdClass ? $this->bacs_debit = new \StripeSDK\DTOs\Payment\MethodBacsDebit($value) : parent::assignMember($name, $value),
            'billing_details' => $value instanceof \stdClass ? $this->billing_details = new \StripeSDK\DTOs\Billing\Details($value) : parent::assignMember($name, $value),
            'bizum' => $value instanceof \stdClass ? $this->bizum = new \StripeSDK\DTOs\Payment\MethodBizum($value) : parent::assignMember($name, $value),
            'blik' => $value instanceof \stdClass ? $this->blik = new \StripeSDK\DTOs\Payment\MethodBlik($value) : parent::assignMember($name, $value),
            'boleto' => $value instanceof \stdClass ? $this->boleto = new \StripeSDK\DTOs\Payment\MethodBoleto($value) : parent::assignMember($name, $value),
            'card' => $value instanceof \stdClass ? $this->card = new \StripeSDK\DTOs\Payment\MethodCard($value) : parent::assignMember($name, $value),
            'card_present' => $value instanceof \stdClass ? $this->card_present = new \StripeSDK\DTOs\Payment\MethodCardPresent($value) : parent::assignMember($name, $value),
            'cashapp' => $value instanceof \stdClass ? $this->cashapp = new \StripeSDK\DTOs\Payment\MethodCashapp($value) : parent::assignMember($name, $value),
            'created' => is_int($value) ? $this->created = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \StripeSDK\DTOs\Payment\MethodCustom($value) : parent::assignMember($name, $value),
            'customer_account' => $value === null || is_string($value) ? $this->customer_account = $value : parent::assignMember($name, $value),
            'eps' => $value instanceof \stdClass ? $this->eps = new \StripeSDK\DTOs\Payment\MethodEps($value) : parent::assignMember($name, $value),
            'fpx' => $value instanceof \stdClass ? $this->fpx = new \StripeSDK\DTOs\Payment\MethodFpx($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'ideal' => $value instanceof \stdClass ? $this->ideal = new \StripeSDK\DTOs\Payment\MethodIdeal($value) : parent::assignMember($name, $value),
            'interac_present' => $value instanceof \stdClass ? $this->interac_present = new \StripeSDK\DTOs\Payment\MethodInteracPresent($value) : parent::assignMember($name, $value),
            'klarna' => $value instanceof \stdClass ? $this->klarna = new \StripeSDK\DTOs\Payment\MethodKlarna($value) : parent::assignMember($name, $value),
            'kr_card' => $value instanceof \stdClass ? $this->kr_card = new \StripeSDK\DTOs\Payment\MethodKrCard($value) : parent::assignMember($name, $value),
            'link' => $value instanceof \stdClass ? $this->link = new \StripeSDK\DTOs\Payment\MethodLink($value) : parent::assignMember($name, $value),
            'livemode' => is_bool($value) ? $this->livemode = $value : parent::assignMember($name, $value),
            'metadata' => $value === null || $value instanceof \stdClass ? $this->metadata = $value === null ? null : new \StripeSDK\DTOs\Payment\Method\MetadataMap($value) : parent::assignMember($name, $value),
            'naver_pay' => $value instanceof \stdClass ? $this->naver_pay = new \StripeSDK\DTOs\Payment\MethodNaverPay($value) : parent::assignMember($name, $value),
            'nz_bank_account' => $value instanceof \stdClass ? $this->nz_bank_account = new \StripeSDK\DTOs\Payment\MethodNzBankAccount($value) : parent::assignMember($name, $value),
            'object' => is_string($value) ? $this->object = \StripeSDK\Enums\Object\PaymentMethodEnum::from($value) : parent::assignMember($name, $value),
            'p24' => $value instanceof \stdClass ? $this->p24 = new \StripeSDK\DTOs\Payment\MethodP24($value) : parent::assignMember($name, $value),
            'paypal' => $value instanceof \stdClass ? $this->paypal = new \StripeSDK\DTOs\Payment\MethodPaypal($value) : parent::assignMember($name, $value),
            'payto' => $value instanceof \stdClass ? $this->payto = new \StripeSDK\DTOs\Payment\MethodPayto($value) : parent::assignMember($name, $value),
            'pix' => $value instanceof \stdClass ? $this->pix = new \StripeSDK\DTOs\Payment\MethodPix($value) : parent::assignMember($name, $value),
            'radar_options' => $value instanceof \stdClass ? $this->radar_options = new \StripeSDK\DTOs\Radar\RadarOptions($value) : parent::assignMember($name, $value),
            'sepa_debit' => $value instanceof \stdClass ? $this->sepa_debit = new \StripeSDK\DTOs\Payment\MethodSepaDebit($value) : parent::assignMember($name, $value),
            'sofort' => $value instanceof \stdClass ? $this->sofort = new \StripeSDK\DTOs\Payment\MethodSofort($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\MethodPreviewEnum::from($value) : parent::assignMember($name, $value),
            'upi' => $value instanceof \stdClass ? $this->upi = new \StripeSDK\DTOs\Payment\MethodUpi($value) : parent::assignMember($name, $value),
            'us_bank_account' => $value instanceof \stdClass ? $this->us_bank_account = new \StripeSDK\DTOs\Payment\MethodUsBankAccount($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
