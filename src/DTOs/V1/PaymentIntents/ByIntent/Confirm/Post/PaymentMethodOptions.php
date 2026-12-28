<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit\Option1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Affirm\Option1 as AffirmOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AfterpayClearpay\Option1 as AfterpayClearpayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Alipay\Option1 as AlipayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Alma\Option1 as AlmaOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AmazonPay\Option1 as AmazonPayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AuBecsDebit\Option1 as AuBecsDebitOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\BacsDebit\Option1 as BacsDebitOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Bancontact\Option1 as BancontactOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Billie\Option1 as BillieOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Blik\Option1 as BlikOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Boleto\Option1 as BoletoOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1 as CardOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent\Option1 as CardPresentOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Cashapp\Option1 as CashappOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Crypto\Option1 as CryptoOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CustomerBalance\Option1 as CustomerBalanceOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Eps\Option1 as EpsOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Fpx\Option1 as FpxOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Giropay\Option1 as GiropayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Grabpay\Option1 as GrabpayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Ideal\Option1 as IdealOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\KakaoPay\Option1 as KakaoPayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1 as KlarnaOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Konbini\Option1 as KonbiniOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\KrCard\Option1 as KrCardOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Link\Option1 as LinkOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\MbWay\Option1 as MbWayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Mobilepay\Option1 as MobilepayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Multibanco\Option1 as MultibancoOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\NaverPay\Option1 as NaverPayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\NzBankAccount\Option1 as NzBankAccountOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Oxxo\Option1 as OxxoOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\P24\Option1 as P24Option1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payco\Option1 as PaycoOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Paynow\Option1 as PaynowOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Paypal\Option1 as PaypalOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payto\Option1 as PaytoOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix\Option1 as PixOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Promptpay\Option1 as PromptpayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\RevolutPay\Option1 as RevolutPayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\SamsungPay\Option1 as SamsungPayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Satispay\Option1 as SatispayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Scalapay\Option1 as ScalapayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\SepaDebit\Option1 as SepaDebitOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Sequra\Option1 as SequraOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Sofort\Option1 as SofortOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Sunbit\Option1 as SunbitOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Swish\Option1 as SwishOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Twint\Option1 as TwintOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Upi\Option1 as UpiOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Option1 as UsBankAccountOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\WechatPay\Option1 as WechatPayOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Zip\Option1 as ZipOption1;

final class PaymentMethodOptions extends DTO
{
    public string|Option1 $acss_debit;

    public string|AffirmOption1 $affirm;

    public string|AfterpayClearpayOption1 $afterpay_clearpay;

    public string|AlipayOption1 $alipay;

    public string|AlmaOption1 $alma;

    public string|AmazonPayOption1 $amazon_pay;

    public string|AuBecsDebitOption1 $au_becs_debit;

    public string|BacsDebitOption1 $bacs_debit;

    public string|BancontactOption1 $bancontact;

    public string|BillieOption1 $billie;

    public string|stdClass $bizum;

    public string|BlikOption1 $blik;

    public string|BoletoOption1 $boleto;

    public string|CardOption1 $card;

    public string|CardPresentOption1 $card_present;

    public string|CashappOption1 $cashapp;

    public string|CryptoOption1 $crypto;

    public string|CustomerBalanceOption1 $customer_balance;

    public string|EpsOption1 $eps;

    public string|FpxOption1 $fpx;

    public string|GiropayOption1 $giropay;

    public string|GrabpayOption1 $grabpay;

    public string|IdealOption1 $ideal;

    public string|stdClass $interac_present;

    public string|KakaoPayOption1 $kakao_pay;

    public string|KlarnaOption1 $klarna;

    public string|KonbiniOption1 $konbini;

    public string|KrCardOption1 $kr_card;

    public string|LinkOption1 $link;

    public string|MbWayOption1 $mb_way;

    public string|MobilepayOption1 $mobilepay;

    public string|MultibancoOption1 $multibanco;

    public string|NaverPayOption1 $naver_pay;

    public string|NzBankAccountOption1 $nz_bank_account;

    public string|OxxoOption1 $oxxo;

    public string|P24Option1 $p24;

    public string|stdClass $pay_by_bank;

    public string|PaycoOption1 $payco;

    public string|PaynowOption1 $paynow;

    public string|PaypalOption1 $paypal;

    public string|stdClass $paypay;

    public string|PaytoOption1 $payto;

    public string|PixOption1 $pix;

    public string|PromptpayOption1 $promptpay;

    public string|RevolutPayOption1 $revolut_pay;

    public string|SamsungPayOption1 $samsung_pay;

    public string|SatispayOption1 $satispay;

    public string|ScalapayOption1 $scalapay;

    public string|SepaDebitOption1 $sepa_debit;

    public string|SequraOption1 $sequra;

    public string|SofortOption1 $sofort;

    public string|SunbitOption1 $sunbit;

    public string|SwishOption1 $swish;

    public string|TwintOption1 $twint;

    public string|UpiOption1 $upi;

    public string|UsBankAccountOption1 $us_bank_account;

    public string|WechatPayOption1 $wechat_pay;

    public string|ZipOption1 $zip;
}
