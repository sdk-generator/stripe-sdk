<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post;

/**
 * payment_method_data_params
 *
 * If provided, this hash will be used to create a PaymentMethod.
 */
final class MethodDataDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\AcssDebitDTO $acss_debit;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataAffirmDTO $affirm;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\AfterpayClearpayDTO $afterpay_clearpay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataAlipayDTO $alipay;
    public \StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\AllowRedisplayEnum $allow_redisplay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataAlmaDTO $alma;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\AmazonPayDTO $amazon_pay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\BecsDebitDTO $au_becs_debit;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\BacsDebitDTO $bacs_debit;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataBancontactDTO $bancontact;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataBillieDTO $billie;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\BillingDetailsDTO $billing_details;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataBizumDTO $bizum;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataBlikDTO $blik;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataBoletoDTO $boleto;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataCashappDTO $cashapp;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataCryptoDTO $crypto;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\CustomerBalanceDTO $customer_balance;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataEpsDTO $eps;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataFpxDTO $fpx;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataGiropayDTO $giropay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataGrabpayDTO $grabpay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataIdealDTO $ideal;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\InteracPresentDTO $interac_present;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\KakaoPayDTO $kakao_pay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataKlarnaDTO $klarna;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataKonbiniDTO $konbini;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\KrCardDTO $kr_card;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataLinkDTO $link;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\MbWayDTO $mb_way;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataMetadataMap $metadata;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataMobilepayDTO $mobilepay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataMultibancoDTO $multibanco;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\NaverPayDTO $naver_pay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\BankAccountDTO $nz_bank_account;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataOxxoDTO $oxxo;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataP24DTO $p24;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\ByBankDTO $pay_by_bank;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataPaycoDTO $payco;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataPaynowDTO $paynow;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataPaypalDTO $paypal;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataPaypayDTO $paypay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataPaytoDTO $payto;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataPixDTO $pix;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataPromptpayDTO $promptpay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\RadarOptionsDTO $radar_options;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\RevolutPayDTO $revolut_pay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\SamsungPayDTO $samsung_pay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataSatispayDTO $satispay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataScalapayDTO $scalapay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\SepaDebitDTO $sepa_debit;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataSequraDTO $sequra;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataSofortDTO $sofort;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataSunbitDTO $sunbit;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataSwishDTO $swish;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataTwintDTO $twint;
    public \StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataTypeEnum $type;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataUpiDTO $upi;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\UsBankAccount\BankAccountDTO $us_bank_account;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\WechatPayDTO $wechat_pay;
    public \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataZipDTO $zip;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'allow_redisplay' => is_string($value) ? $this->allow_redisplay = \StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\AllowRedisplayEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\DataTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
