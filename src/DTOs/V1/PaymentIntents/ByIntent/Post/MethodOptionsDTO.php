<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post;

/**
 * payment_method_options_param
 *
 * Payment-method-specific configuration for this PaymentIntent.
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\AcssDebitDTO|\SDKGenerator\Runtime\Clear $acss_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsAffirmDTO|\SDKGenerator\Runtime\Clear $affirm;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\AfterpayClearpayDTO|\SDKGenerator\Runtime\Clear $afterpay_clearpay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsAlipayDTO|\SDKGenerator\Runtime\Clear $alipay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsAlmaDTO|\SDKGenerator\Runtime\Clear $alma;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\AmazonPayDTO|\SDKGenerator\Runtime\Clear $amazon_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\BecsDebitDTO|\SDKGenerator\Runtime\Clear $au_becs_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\BacsDebitDTO|\SDKGenerator\Runtime\Clear $bacs_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsBancontactDTO|\SDKGenerator\Runtime\Clear $bancontact;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsBillieDTO|\SDKGenerator\Runtime\Clear $billie;
    public \stdClass|\SDKGenerator\Runtime\Clear $bizum;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsBlikDTO|\SDKGenerator\Runtime\Clear $blik;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsBoletoDTO|\SDKGenerator\Runtime\Clear $boleto;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsCardDTO|\SDKGenerator\Runtime\Clear $card;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\CardPresentDTO|\SDKGenerator\Runtime\Clear $card_present;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsCashappDTO|\SDKGenerator\Runtime\Clear $cashapp;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsCryptoDTO|\SDKGenerator\Runtime\Clear $crypto;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\CustomerBalanceDTO|\SDKGenerator\Runtime\Clear $customer_balance;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsEpsDTO|\SDKGenerator\Runtime\Clear $eps;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsFpxDTO|\SDKGenerator\Runtime\Clear $fpx;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsGiropayDTO|\SDKGenerator\Runtime\Clear $giropay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsGrabpayDTO|\SDKGenerator\Runtime\Clear $grabpay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsIdealDTO|\SDKGenerator\Runtime\Clear $ideal;
    public \stdClass|\SDKGenerator\Runtime\Clear $interac_present;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\KakaoPayDTO|\SDKGenerator\Runtime\Clear $kakao_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsKlarnaDTO|\SDKGenerator\Runtime\Clear $klarna;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsKonbiniDTO|\SDKGenerator\Runtime\Clear $konbini;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\KrCardDTO|\SDKGenerator\Runtime\Clear $kr_card;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsLinkDTO|\SDKGenerator\Runtime\Clear $link;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\MbWayDTO|\SDKGenerator\Runtime\Clear $mb_way;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsMobilepayDTO|\SDKGenerator\Runtime\Clear $mobilepay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsMultibancoDTO|\SDKGenerator\Runtime\Clear $multibanco;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\NaverPayDTO|\SDKGenerator\Runtime\Clear $naver_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\BankAccountDTO|\SDKGenerator\Runtime\Clear $nz_bank_account;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsOxxoDTO|\SDKGenerator\Runtime\Clear $oxxo;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsP24DTO|\SDKGenerator\Runtime\Clear $p24;
    public \stdClass|\SDKGenerator\Runtime\Clear $pay_by_bank;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPaycoDTO|\SDKGenerator\Runtime\Clear $payco;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPaynowDTO|\SDKGenerator\Runtime\Clear $paynow;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPaypalDTO|\SDKGenerator\Runtime\Clear $paypal;
    public \stdClass|\SDKGenerator\Runtime\Clear $paypay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPaytoDTO|\SDKGenerator\Runtime\Clear $payto;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPixDTO|\SDKGenerator\Runtime\Clear $pix;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPromptpayDTO|\SDKGenerator\Runtime\Clear $promptpay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\RevolutPayDTO|\SDKGenerator\Runtime\Clear $revolut_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\SamsungPayDTO|\SDKGenerator\Runtime\Clear $samsung_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsSatispayDTO|\SDKGenerator\Runtime\Clear $satispay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsScalapayDTO|\SDKGenerator\Runtime\Clear $scalapay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\SepaDebitDTO|\SDKGenerator\Runtime\Clear $sepa_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsSequraDTO|\SDKGenerator\Runtime\Clear $sequra;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsSofortDTO|\SDKGenerator\Runtime\Clear $sofort;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsSunbitDTO|\SDKGenerator\Runtime\Clear $sunbit;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsSwishDTO|\SDKGenerator\Runtime\Clear $swish;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsTwintDTO|\SDKGenerator\Runtime\Clear $twint;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsUpiDTO|\SDKGenerator\Runtime\Clear $upi;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\BankAccountDTO|\SDKGenerator\Runtime\Clear $us_bank_account;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\WechatPayDTO|\SDKGenerator\Runtime\Clear $wechat_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsZipDTO|\SDKGenerator\Runtime\Clear $zip;
}
