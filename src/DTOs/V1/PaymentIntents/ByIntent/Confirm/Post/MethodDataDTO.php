<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post;

/**
 * payment_method_data_params
 *
 * If provided, this hash will be used to create a PaymentMethod. The new PaymentMethod will appear
 * in the [payment_method](https://docs.stripe.com/api/payment_intents/object#payment_intent_object-payment_method)
 * property on the PaymentIntent.
 */
final class MethodDataDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\AcssDebitDTO $acss_debit;
    public \stdClass $affirm;
    public \stdClass $afterpay_clearpay;
    public \stdClass $alipay;
    public \StripeSDK\Enums\AllowRedisplayEnum $allow_redisplay;
    public \stdClass $alma;
    public \stdClass $amazon_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\BecsDebitDTO $au_becs_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\BacsDebitDTO $bacs_debit;
    public \stdClass $bancontact;
    public \stdClass $billie;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\BillingDetailsDTO $billing_details;
    public \stdClass $bizum;
    public \stdClass $blik;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\DataBoletoDTO $boleto;
    public \stdClass $cashapp;
    public \stdClass $crypto;
    public \stdClass $customer_balance;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\DataEpsDTO $eps;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\DataFpxDTO $fpx;
    public \stdClass $giropay;
    public \stdClass $grabpay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\DataIdealDTO $ideal;
    public \stdClass $interac_present;
    public \stdClass $kakao_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\DataKlarnaDTO $klarna;
    public \stdClass $konbini;
    public \stdClass $kr_card;
    public \stdClass $link;
    public \stdClass $mb_way;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\DataMetadataMap $metadata;
    public \stdClass $mobilepay;
    public \stdClass $multibanco;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\NaverPayDTO $naver_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\BankAccountDTO $nz_bank_account;
    public \stdClass $oxxo;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\DataP24DTO $p24;
    public \stdClass $pay_by_bank;
    public \stdClass $payco;
    public \stdClass $paynow;
    public \stdClass $paypal;
    public \stdClass $paypay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\DataPaytoDTO $payto;
    public \stdClass $pix;
    public \stdClass $promptpay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\RadarOptionsDTO $radar_options;
    public \stdClass $revolut_pay;
    public \stdClass $samsung_pay;
    public \stdClass $satispay;
    public \stdClass $scalapay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\SepaDebitDTO $sepa_debit;
    public \stdClass $sequra;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\DataSofortDTO $sofort;
    public \stdClass $sunbit;
    public \stdClass $swish;
    public \stdClass $twint;
    public \StripeSDK\Enums\Type\IntentsPaymentMethodDataEnum $type;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\DataUpiDTO $upi;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\UsBankAccount\BankAccountDTO $us_bank_account;
    public \stdClass $wechat_pay;
    public \stdClass $zip;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'allow_redisplay' => is_string($value) ? $this->allow_redisplay = \StripeSDK\Enums\AllowRedisplayEnum::from($value) : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData\DataMetadataMap($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\IntentsPaymentMethodDataEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
