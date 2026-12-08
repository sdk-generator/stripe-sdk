<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

/**
 * payment_method_options_param
 *
 * Payment-method-specific configuration.
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\AcssDebitDTO $acss_debit;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsAffirmDTO $affirm;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\AfterpayClearpayDTO $afterpay_clearpay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsAlipayDTO $alipay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsAlmaDTO $alma;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\AmazonPayDTO $amazon_pay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\BecsDebitDTO $au_becs_debit;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\BacsDebitDTO $bacs_debit;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsBancontactDTO $bancontact;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsBillieDTO $billie;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsBlikDTO $blik;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsBoletoDTO $boleto;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsCardDTO $card;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsCashappDTO $cashapp;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsCryptoDTO $crypto;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\CustomerBalanceDTO $customer_balance;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\DemoPayDTO $demo_pay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsEpsDTO $eps;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsFpxDTO $fpx;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsGiropayDTO $giropay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsGrabpayDTO $grabpay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsIdealDTO $ideal;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\KakaoPayDTO $kakao_pay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsKlarnaDTO $klarna;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsKonbiniDTO $konbini;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\KrCardDTO $kr_card;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsLinkDTO $link;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsMobilepayDTO $mobilepay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsMultibancoDTO $multibanco;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\NaverPayDTO $naver_pay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsOxxoDTO $oxxo;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsP24DTO $p24;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\ByBankDTO $pay_by_bank;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsPaycoDTO $payco;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsPaynowDTO $paynow;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsPaypalDTO $paypal;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsPaytoDTO $payto;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsPixDTO $pix;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\RevolutPayDTO $revolut_pay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\SamsungPayDTO $samsung_pay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsSatispayDTO $satispay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsScalapayDTO $scalapay;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\SepaDebitDTO $sepa_debit;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsSequraDTO $sequra;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsSofortDTO $sofort;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsSunbitDTO $sunbit;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsSwishDTO $swish;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsTwintDTO $twint;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\OptionsUpiDTO $upi;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\BankAccountDTO $us_bank_account;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\WechatPayDTO $wechat_pay;
}
