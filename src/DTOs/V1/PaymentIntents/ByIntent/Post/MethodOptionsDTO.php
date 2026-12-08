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
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\AcssDebitDTO $acss_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsAffirmDTO $affirm;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\AfterpayClearpayDTO $afterpay_clearpay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsAlipayDTO $alipay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsAlmaDTO $alma;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\AmazonPayDTO $amazon_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\BecsDebitDTO $au_becs_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\BacsDebitDTO $bacs_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsBancontactDTO $bancontact;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsBillieDTO $billie;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsBizumDTO $bizum;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsBlikDTO $blik;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsBoletoDTO $boleto;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsCardDTO $card;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\CardPresentDTO $card_present;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsCashappDTO $cashapp;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsCryptoDTO $crypto;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\CustomerBalanceDTO $customer_balance;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsEpsDTO $eps;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsFpxDTO $fpx;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsGiropayDTO $giropay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsGrabpayDTO $grabpay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsIdealDTO $ideal;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\InteracPresentDTO $interac_present;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\KakaoPayDTO $kakao_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsKlarnaDTO $klarna;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsKonbiniDTO $konbini;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\KrCardDTO $kr_card;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsLinkDTO $link;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\MbWayDTO $mb_way;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsMobilepayDTO $mobilepay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsMultibancoDTO $multibanco;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\NaverPayDTO $naver_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\BankAccountDTO $nz_bank_account;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsOxxoDTO $oxxo;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsP24DTO $p24;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\ByBankDTO $pay_by_bank;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPaycoDTO $payco;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPaynowDTO $paynow;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPaypalDTO $paypal;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPaypayDTO $paypay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPaytoDTO $payto;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPixDTO $pix;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsPromptpayDTO $promptpay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\RevolutPayDTO $revolut_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\SamsungPayDTO $samsung_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsSatispayDTO $satispay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsScalapayDTO $scalapay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\SepaDebitDTO $sepa_debit;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsSequraDTO $sequra;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsSofortDTO $sofort;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsSunbitDTO $sunbit;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsSwishDTO $swish;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsTwintDTO $twint;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsUpiDTO $upi;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\AnyOfUsBankAccount\BankAccountDTO $us_bank_account;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\WechatPayDTO $wechat_pay;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\OptionsZipDTO $zip;
}
