<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post;

/**
 * payment_method_data_params
 *
 * When included, this hash creates a PaymentMethod that is set as the [`payment_method`](https://docs.stripe.com/api/setup_intents/object#setup_intent_object-payment_method)
 * value in the SetupIntent.
 */
final class MethodDataDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\AcssDebitDTO $acss_debit;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataAffirmDTO $affirm;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\AfterpayClearpayDTO $afterpay_clearpay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataAlipayDTO $alipay;
    public \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodData\AllowRedisplayEnum $allow_redisplay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataAlmaDTO $alma;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\AmazonPayDTO $amazon_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\BecsDebitDTO $au_becs_debit;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\BacsDebitDTO $bacs_debit;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataBancontactDTO $bancontact;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataBillieDTO $billie;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\BillingDetailsDTO $billing_details;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataBizumDTO $bizum;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataBlikDTO $blik;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataBoletoDTO $boleto;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataCashappDTO $cashapp;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataCryptoDTO $crypto;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\CustomerBalanceDTO $customer_balance;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataEpsDTO $eps;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataFpxDTO $fpx;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataGiropayDTO $giropay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataGrabpayDTO $grabpay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataIdealDTO $ideal;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\InteracPresentDTO $interac_present;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\KakaoPayDTO $kakao_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataKlarnaDTO $klarna;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataKonbiniDTO $konbini;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\KrCardDTO $kr_card;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataLinkDTO $link;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\MbWayDTO $mb_way;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataMetadataMap $metadata;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataMobilepayDTO $mobilepay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataMultibancoDTO $multibanco;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\NaverPayDTO $naver_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\BankAccountDTO $nz_bank_account;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataOxxoDTO $oxxo;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataP24DTO $p24;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\ByBankDTO $pay_by_bank;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataPaycoDTO $payco;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataPaynowDTO $paynow;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataPaypalDTO $paypal;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataPaypayDTO $paypay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataPaytoDTO $payto;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataPixDTO $pix;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataPromptpayDTO $promptpay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\RadarOptionsDTO $radar_options;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\RevolutPayDTO $revolut_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\SamsungPayDTO $samsung_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataSatispayDTO $satispay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataScalapayDTO $scalapay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\SepaDebitDTO $sepa_debit;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataSequraDTO $sequra;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataSofortDTO $sofort;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataSunbitDTO $sunbit;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataSwishDTO $swish;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataTwintDTO $twint;
    public \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataTypeEnum $type;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataUpiDTO $upi;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\UsBankAccount\BankAccountDTO $us_bank_account;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\WechatPayDTO $wechat_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataZipDTO $zip;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'allow_redisplay' => is_string($value) ? $this->allow_redisplay = \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodData\AllowRedisplayEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodData\DataTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
