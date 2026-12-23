<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit\Option1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Affirm\Option1 as Option12;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AfterpayClearpay\Option1 as Option13;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Alipay\Option1 as Option14;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Alma\Option1 as Option15;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AmazonPay\Option1 as Option16;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AuBecsDebit\Option1 as Option17;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\BacsDebit\Option1 as Option18;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Bancontact\Option1 as Option19;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Billie\Option1 as Option110;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Blik\Option1 as Option111;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Boleto\Option1 as Option112;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1 as Option113;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent\Option1 as Option114;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Cashapp\Option1 as Option115;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Crypto\Option1 as Option116;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CustomerBalance\Option1 as Option117;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Eps\Option1 as Option118;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Fpx\Option1 as Option119;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Giropay\Option1 as Option120;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Grabpay\Option1 as Option121;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Ideal\Option1 as Option122;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\KakaoPay\Option1 as Option123;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1 as Option124;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Konbini\Option1 as Option125;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\KrCard\Option1 as Option126;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Link\Option1 as Option127;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\MbWay\Option1 as Option128;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Mobilepay\Option1 as Option129;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Multibanco\Option1 as Option130;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\NaverPay\Option1 as Option131;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\NzBankAccount\Option1 as Option132;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Oxxo\Option1 as Option133;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\P24\Option1 as Option134;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payco\Option1 as Option135;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Paynow\Option1 as Option136;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Paypal\Option1 as Option137;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payto\Option1 as Option138;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix\Option1 as Option139;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Promptpay\Option1 as Option140;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\RevolutPay\Option1 as Option141;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\SamsungPay\Option1 as Option142;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Satispay\Option1 as Option143;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Scalapay\Option1 as Option144;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\SepaDebit\Option1 as Option145;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Sequra\Option1 as Option146;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Sofort\Option1 as Option147;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Sunbit\Option1 as Option148;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Swish\Option1 as Option149;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Twint\Option1 as Option150;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Upi\Option1 as Option151;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Option1 as Option152;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\WechatPay\Option1 as Option153;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Zip\Option1 as Option154;

final class PaymentMethodOptions extends DTO
{
    public string|Option1 $acss_debit;

    public string|Option12 $affirm;

    public string|Option13 $afterpay_clearpay;

    public string|Option14 $alipay;

    public string|Option15 $alma;

    public string|Option16 $amazon_pay;

    public string|Option17 $au_becs_debit;

    public string|Option18 $bacs_debit;

    public string|Option19 $bancontact;

    public string|Option110 $billie;

    public string|stdClass $bizum;

    public string|Option111 $blik;

    public string|Option112 $boleto;

    public string|Option113 $card;

    public string|Option114 $card_present;

    public string|Option115 $cashapp;

    public string|Option116 $crypto;

    public string|Option117 $customer_balance;

    public string|Option118 $eps;

    public string|Option119 $fpx;

    public string|Option120 $giropay;

    public string|Option121 $grabpay;

    public string|Option122 $ideal;

    public string|stdClass $interac_present;

    public string|Option123 $kakao_pay;

    public string|Option124 $klarna;

    public string|Option125 $konbini;

    public string|Option126 $kr_card;

    public string|Option127 $link;

    public string|Option128 $mb_way;

    public string|Option129 $mobilepay;

    public string|Option130 $multibanco;

    public string|Option131 $naver_pay;

    public string|Option132 $nz_bank_account;

    public string|Option133 $oxxo;

    public string|Option134 $p24;

    public string|stdClass $pay_by_bank;

    public string|Option135 $payco;

    public string|Option136 $paynow;

    public string|Option137 $paypal;

    public string|stdClass $paypay;

    public string|Option138 $payto;

    public string|Option139 $pix;

    public string|Option140 $promptpay;

    public string|Option141 $revolut_pay;

    public string|Option142 $samsung_pay;

    public string|Option143 $satispay;

    public string|Option144 $scalapay;

    public string|Option145 $sepa_debit;

    public string|Option146 $sequra;

    public string|Option147 $sofort;

    public string|Option148 $sunbit;

    public string|Option149 $swish;

    public string|Option150 $twint;

    public string|Option151 $upi;

    public string|Option152 $us_bank_account;

    public string|Option153 $wechat_pay;

    public string|Option154 $zip;
}
