<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post;

/**
 * payment_method_options_param
 *
 * Payment method-specific configuration for this PaymentIntent.
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\AcssDebitDTO $acss_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsAffirmDTO $affirm;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\AfterpayClearpayDTO $afterpay_clearpay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsAlipayDTO $alipay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsAlmaDTO $alma;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\AmazonPayDTO $amazon_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\BecsDebitDTO $au_becs_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\BacsDebitDTO $bacs_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsBancontactDTO $bancontact;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsBillieDTO $billie;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsBizumDTO $bizum;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsBlikDTO $blik;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsBoletoDTO $boleto;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsCardDTO $card;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\CardPresentDTO $card_present;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsCashappDTO $cashapp;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsCryptoDTO $crypto;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\CustomerBalanceDTO $customer_balance;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsEpsDTO $eps;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsFpxDTO $fpx;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsGiropayDTO $giropay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsGrabpayDTO $grabpay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsIdealDTO $ideal;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\InteracPresentDTO $interac_present;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\KakaoPayDTO $kakao_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsKlarnaDTO $klarna;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsKonbiniDTO $konbini;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\KrCardDTO $kr_card;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsLinkDTO $link;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\MbWayDTO $mb_way;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsMobilepayDTO $mobilepay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsMultibancoDTO $multibanco;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\NaverPayDTO $naver_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\BankAccountDTO $nz_bank_account;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsOxxoDTO $oxxo;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsP24DTO $p24;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\ByBankDTO $pay_by_bank;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsPaycoDTO $payco;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsPaynowDTO $paynow;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsPaypalDTO $paypal;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsPaypayDTO $paypay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsPaytoDTO $payto;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsPixDTO $pix;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsPromptpayDTO $promptpay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\RevolutPayDTO $revolut_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\SamsungPayDTO $samsung_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsSatispayDTO $satispay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsScalapayDTO $scalapay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\SepaDebitDTO $sepa_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsSequraDTO $sequra;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsSofortDTO $sofort;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsSunbitDTO $sunbit;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsSwishDTO $swish;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsTwintDTO $twint;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsUpiDTO $upi;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\AnyOfUsBankAccount\BankAccountDTO $us_bank_account;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\WechatPayDTO $wechat_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\OptionsZipDTO $zip;
}
