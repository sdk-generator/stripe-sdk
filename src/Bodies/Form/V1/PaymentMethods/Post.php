<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\PaymentMethods;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'acss_debit' => 'nested',
        'affirm' => 'nested',
        'afterpay_clearpay' => 'nested',
        'alipay' => 'nested',
        'alma' => 'nested',
        'amazon_pay' => 'nested',
        'au_becs_debit' => 'nested',
        'bacs_debit' => 'nested',
        'bancontact' => 'nested',
        'billie' => 'nested',
        'billing_details' => 'nested',
        'bizum' => 'nested',
        'blik' => 'nested',
        'boleto' => 'nested',
        'card' => 'nested',
        'cashapp' => 'nested',
        'crypto' => 'nested',
        'custom' => 'nested',
        'customer_balance' => 'nested',
        'eps' => 'nested',
        'expand' => 'nested',
        'fpx' => 'nested',
        'giropay' => 'nested',
        'grabpay' => 'nested',
        'ideal' => 'nested',
        'interac_present' => 'nested',
        'kakao_pay' => 'nested',
        'klarna' => 'nested',
        'konbini' => 'nested',
        'kr_card' => 'nested',
        'link' => 'nested',
        'mb_way' => 'nested',
        'metadata' => 'deepObject',
        'mobilepay' => 'nested',
        'multibanco' => 'nested',
        'naver_pay' => 'nested',
        'nz_bank_account' => 'nested',
        'oxxo' => 'nested',
        'p24' => 'nested',
        'pay_by_bank' => 'nested',
        'payco' => 'nested',
        'paynow' => 'nested',
        'paypal' => 'nested',
        'paypay' => 'nested',
        'payto' => 'nested',
        'pix' => 'nested',
        'promptpay' => 'nested',
        'radar_options' => 'nested',
        'revolut_pay' => 'nested',
        'samsung_pay' => 'nested',
        'satispay' => 'nested',
        'scalapay' => 'nested',
        'sepa_debit' => 'nested',
        'sequra' => 'nested',
        'sofort' => 'nested',
        'sunbit' => 'nested',
        'swish' => 'nested',
        'twint' => 'nested',
        'upi' => 'nested',
        'us_bank_account' => 'nested',
        'wechat_pay' => 'nested',
        'zip' => 'nested',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'payment_method' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * If this is an `acss_debit` PaymentMethod, this hash contains details about the ACSS Debit payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\AcssDebitDTO $acss_debit;
    /**
     * If this is an `affirm` PaymentMethod, this hash contains details about the Affirm payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsAffirmDTO $affirm;
    /**
     * If this is an `AfterpayClearpay` PaymentMethod, this hash contains details about the AfterpayClearpay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\AfterpayClearpayDTO $afterpay_clearpay;
    /**
     * If this is an `Alipay` PaymentMethod, this hash contains details about the Alipay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsAlipayDTO $alipay;
    /**
     * This field indicates whether this payment method can be shown again to its customer in a checkout flow. Stripe products such as Checkout and Elements use this field to determine whether a payment method can be shown as a saved payment method in a checkout flow. The field defaults to `unspecified`.
     */
    public \StripeSDK\Enums\V1\PaymentMethods\Post\AllowRedisplayEnum $allow_redisplay;
    /**
     * If this is an Alma PaymentMethod, this hash contains details about the Alma payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsAlmaDTO $alma;
    /**
     * If this is an AmazonPay PaymentMethod, this hash contains details about the AmazonPay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\AmazonPayDTO $amazon_pay;
    /**
     * If this is an `au_becs_debit` PaymentMethod, this hash contains details about the bank account.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\BecsDebitDTO $au_becs_debit;
    /**
     * If this is a `bacs_debit` PaymentMethod, this hash contains details about the Bacs Direct Debit bank account.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\BacsDebitDTO $bacs_debit;
    /**
     * If this is a `bancontact` PaymentMethod, this hash contains details about the Bancontact payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsBancontactDTO $bancontact;
    /**
     * If this is a `billie` PaymentMethod, this hash contains details about the Billie payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsBillieDTO $billie;
    /**
     * Billing information associated with the PaymentMethod that may be used or required by particular types of payment methods.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\BillingDetailsDTO $billing_details;
    /**
     * If this is a `bizum` PaymentMethod, this hash contains details about the Bizum payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsBizumDTO $bizum;
    /**
     * If this is a `blik` PaymentMethod, this hash contains details about the BLIK payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsBlikDTO $blik;
    /**
     * If this is a `boleto` PaymentMethod, this hash contains details about the Boleto payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsBoletoDTO $boleto;
    /**
     * If this is a `card` PaymentMethod, this hash contains the user's card details. For backwards compatibility, you can alternatively provide a Stripe token (e.g., for Apple Pay, Amex Express Checkout, or legacy Checkout) into the card hash with format `card: {token: "tok_visa"}`. When providing a card number, you must meet the requirements for [PCI compliance](https://stripe.com/docs/security#validating-pci-compliance). We strongly recommend using Stripe.js instead of interacting with this API directly.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsCardDTO $card;
    /**
     * If this is a `cashapp` PaymentMethod, this hash contains details about the Cash App Pay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsCashappDTO $cashapp;
    /**
     * If this is a Crypto PaymentMethod, this hash contains details about the Crypto payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsCryptoDTO $crypto;
    /**
     * If this is a `custom` PaymentMethod, this hash contains details about the Custom payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsCustomDTO $custom;
    /**
     * The `Customer` to whom the original PaymentMethod is attached.
     */
    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    /**
     * If this is a `customer_balance` PaymentMethod, this hash contains details about the CustomerBalance payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\CustomerBalanceDTO $customer_balance;
    /**
     * If this is an `eps` PaymentMethod, this hash contains details about the EPS payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsEpsDTO $eps;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    /**
     * If this is an `fpx` PaymentMethod, this hash contains details about the FPX payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsFpxDTO $fpx;
    /**
     * If this is a `giropay` PaymentMethod, this hash contains details about the Giropay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsGiropayDTO $giropay;
    /**
     * If this is a `grabpay` PaymentMethod, this hash contains details about the GrabPay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsGrabpayDTO $grabpay;
    /**
     * If this is an `ideal` PaymentMethod, this hash contains details about the iDEAL payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsIdealDTO $ideal;
    /**
     * If this is an `interac_present` PaymentMethod, this hash contains details about the Interac Present payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\InteracPresentDTO $interac_present;
    /**
     * If this is a `kakao_pay` PaymentMethod, this hash contains details about the Kakao Pay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\KakaoPayDTO $kakao_pay;
    /**
     * If this is a `klarna` PaymentMethod, this hash contains details about the Klarna payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsKlarnaDTO $klarna;
    /**
     * If this is a `konbini` PaymentMethod, this hash contains details about the Konbini payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsKonbiniDTO $konbini;
    /**
     * If this is a `kr_card` PaymentMethod, this hash contains details about the Korean Card payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\KrCardDTO $kr_card;
    /**
     * If this is an `Link` PaymentMethod, this hash contains details about the Link payment method (Link is also known as Onelink in the UK).
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsLinkDTO $link;
    /**
     * If this is a MB WAY PaymentMethod, this hash contains details about the MB WAY payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\MbWayDTO $mb_way;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsMetadataMap $metadata;
    /**
     * If this is a `mobilepay` PaymentMethod, this hash contains details about the MobilePay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsMobilepayDTO $mobilepay;
    /**
     * If this is a `multibanco` PaymentMethod, this hash contains details about the Multibanco payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsMultibancoDTO $multibanco;
    /**
     * If this is a `naver_pay` PaymentMethod, this hash contains details about the Naver Pay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\NaverPayDTO $naver_pay;
    /**
     * If this is an nz_bank_account PaymentMethod, this hash contains details about the nz_bank_account payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\BankAccountDTO $nz_bank_account;
    /**
     * If this is an `oxxo` PaymentMethod, this hash contains details about the OXXO payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsOxxoDTO $oxxo;
    /**
     * If this is a `p24` PaymentMethod, this hash contains details about the P24 payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsP24DTO $p24;
    /**
     * If this is a `pay_by_bank` PaymentMethod, this hash contains details about the PayByBank payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\ByBankDTO $pay_by_bank;
    /**
     * If this is a `payco` PaymentMethod, this hash contains details about the PAYCO payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsPaycoDTO $payco;
    /**
     * The PaymentMethod to share.
     */
    public string $payment_method {
        set {
            $this->assigning('payment_method', $value);
            $this->payment_method = $value;
        }
    }
    /**
     * If this is a `paynow` PaymentMethod, this hash contains details about the PayNow payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsPaynowDTO $paynow;
    /**
     * If this is a `paypal` PaymentMethod, this hash contains details about the PayPal payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsPaypalDTO $paypal;
    /**
     * If this is a `paypay` PaymentMethod, this hash contains details about the PayPay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsPaypayDTO $paypay;
    /**
     * If this is a `payto` PaymentMethod, this hash contains details about the PayTo payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsPaytoDTO $payto;
    /**
     * If this is a `pix` PaymentMethod, this hash contains details about the Pix payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsPixDTO $pix;
    /**
     * If this is a `promptpay` PaymentMethod, this hash contains details about the PromptPay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsPromptpayDTO $promptpay;
    /**
     * Options to configure Radar. See [Radar Session](https://docs.stripe.com/radar/radar-session) for more information.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\RadarOptionsDTO $radar_options;
    /**
     * If this is a `revolut_pay` PaymentMethod, this hash contains details about the Revolut Pay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\RevolutPayDTO $revolut_pay;
    /**
     * If this is a `samsung_pay` PaymentMethod, this hash contains details about the SamsungPay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\SamsungPayDTO $samsung_pay;
    /**
     * If this is a `satispay` PaymentMethod, this hash contains details about the Satispay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsSatispayDTO $satispay;
    /**
     * If this is a Scalapay PaymentMethod, this hash contains details about the Scalapay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsScalapayDTO $scalapay;
    /**
     * If this is a `sepa_debit` PaymentMethod, this hash contains details about the SEPA debit bank account.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\SepaDebitDTO $sepa_debit;
    /**
     * If this is a SeQura PaymentMethod, this hash contains details about the SeQura payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsSequraDTO $sequra;
    /**
     * If this is a `sofort` PaymentMethod, this hash contains details about the SOFORT payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsSofortDTO $sofort;
    /**
     * If this is a `sunbit` PaymentMethod, this hash contains details about the Sunbit payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsSunbitDTO $sunbit;
    /**
     * If this is a `swish` PaymentMethod, this hash contains details about the Swish payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsSwishDTO $swish;
    /**
     * If this is a TWINT PaymentMethod, this hash contains details about the TWINT payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsTwintDTO $twint;
    /**
     * The type of the PaymentMethod. An additional hash is included on the PaymentMethod with a name matching this value. It contains additional information specific to the PaymentMethod type.
     */
    public \StripeSDK\Enums\V1\PaymentMethods\Post\PaymentMethodsTypeEnum $type;
    /**
     * If this is a `upi` PaymentMethod, this hash contains details about the UPI payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsUpiDTO $upi;
    /**
     * If this is an `us_bank_account` PaymentMethod, this hash contains details about the US bank account payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\UsBankAccount\BankAccountDTO $us_bank_account;
    /**
     * If this is an `wechat_pay` PaymentMethod, this hash contains details about the wechat_pay payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\WechatPayDTO $wechat_pay;
    /**
     * If this is a `zip` PaymentMethod, this hash contains details about the Zip payment method.
     */
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\PaymentMethodsZipDTO $zip;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'allow_redisplay' => is_string($value) ? $this->allow_redisplay = \StripeSDK\Enums\V1\PaymentMethods\Post\AllowRedisplayEnum::from($value) : parent::assignMember($name, $value),
            'customer' => is_string($value) ? $this->customer = $value : parent::assignMember($name, $value),
            'expand' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->expand = new \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection($value) : parent::assignMember($name, $value),
            'payment_method' => is_string($value) ? $this->payment_method = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\PaymentMethods\Post\PaymentMethodsTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
