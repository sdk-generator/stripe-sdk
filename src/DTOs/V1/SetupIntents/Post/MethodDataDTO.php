<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\Post;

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

    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\AcssDebitDTO $acss_debit;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataAffirmDTO $affirm;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\AfterpayClearpayDTO $afterpay_clearpay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataAlipayDTO $alipay;
    public \StripeSDK\Enums\V1\SetupIntents\Post\PaymentMethodData\AllowRedisplayEnum $allow_redisplay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataAlmaDTO $alma;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\AmazonPayDTO $amazon_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\BecsDebitDTO $au_becs_debit;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\BacsDebitDTO $bacs_debit;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataBancontactDTO $bancontact;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataBillieDTO $billie;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\BillingDetailsDTO $billing_details;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataBizumDTO $bizum;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataBlikDTO $blik;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataBoletoDTO $boleto;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataCashappDTO $cashapp;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataCryptoDTO $crypto;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\CustomerBalanceDTO $customer_balance;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataEpsDTO $eps;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataFpxDTO $fpx;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataGiropayDTO $giropay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataGrabpayDTO $grabpay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataIdealDTO $ideal;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\InteracPresentDTO $interac_present;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\KakaoPayDTO $kakao_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataKlarnaDTO $klarna;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataKonbiniDTO $konbini;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\KrCardDTO $kr_card;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataLinkDTO $link;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\MbWayDTO $mb_way;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataMetadataMap $metadata;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataMobilepayDTO $mobilepay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataMultibancoDTO $multibanco;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\NaverPayDTO $naver_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\BankAccountDTO $nz_bank_account;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataOxxoDTO $oxxo;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataP24DTO $p24;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\ByBankDTO $pay_by_bank;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataPaycoDTO $payco;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataPaynowDTO $paynow;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataPaypalDTO $paypal;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataPaypayDTO $paypay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataPaytoDTO $payto;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataPixDTO $pix;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataPromptpayDTO $promptpay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\RadarOptionsDTO $radar_options;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\RevolutPayDTO $revolut_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\SamsungPayDTO $samsung_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataSatispayDTO $satispay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataScalapayDTO $scalapay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\SepaDebitDTO $sepa_debit;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataSequraDTO $sequra;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataSofortDTO $sofort;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataSunbitDTO $sunbit;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataSwishDTO $swish;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataTwintDTO $twint;
    public \StripeSDK\Enums\V1\SetupIntents\Post\PaymentMethodData\DataTypeEnum $type;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataUpiDTO $upi;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\UsBankAccount\BankAccountDTO $us_bank_account;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\WechatPayDTO $wechat_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodData\DataZipDTO $zip;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'allow_redisplay' => is_string($value) ? $this->allow_redisplay = \StripeSDK\Enums\V1\SetupIntents\Post\PaymentMethodData\AllowRedisplayEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\SetupIntents\Post\PaymentMethodData\DataTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
