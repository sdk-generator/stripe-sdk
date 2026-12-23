<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentBodyPaymentMethodOptions extends DTO
{
    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsAcssDebitOption1 $acss_debit;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsAffirmOption1 $affirm;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsAfterpayClearpayOption1 $afterpay_clearpay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsAlipayOption1 $alipay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsAlmaOption1 $alma;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsAmazonPayOption1 $amazon_pay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsAuBecsDebitOption1 $au_becs_debit;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsBacsDebitOption1 $bacs_debit;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsBancontactOption1 $bancontact;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsBillieOption1 $billie;

    public string|stdClass $bizum;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsBlikOption1 $blik;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsBoletoOption1 $boleto;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsCardOption1 $card;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsCardPresentOption1 $card_present;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsCashappOption1 $cashapp;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsCryptoOption1 $crypto;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsCustomerBalanceOption1 $customer_balance;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsEpsOption1 $eps;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsFpxOption1 $fpx;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsGiropayOption1 $giropay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsGrabpayOption1 $grabpay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsIdealOption1 $ideal;

    public string|stdClass $interac_present;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsKakaoPayOption1 $kakao_pay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsKlarnaOption1 $klarna;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsKonbiniOption1 $konbini;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsKrCardOption1 $kr_card;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsLinkOption1 $link;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsMbWayOption1 $mb_way;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsMobilepayOption1 $mobilepay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsMultibancoOption1 $multibanco;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsNaverPayOption1 $naver_pay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsNzBankAccountOption1 $nz_bank_account;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsOxxoOption1 $oxxo;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsP24Option1 $p24;

    public string|stdClass $pay_by_bank;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsPaycoOption1 $payco;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsPaynowOption1 $paynow;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsPaypalOption1 $paypal;

    public string|stdClass $paypay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsPaytoOption1 $payto;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsPixOption1 $pix;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsPromptpayOption1 $promptpay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsRevolutPayOption1 $revolut_pay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsSamsungPayOption1 $samsung_pay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsSatispayOption1 $satispay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsScalapayOption1 $scalapay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsSepaDebitOption1 $sepa_debit;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsSequraOption1 $sequra;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsSofortOption1 $sofort;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsSunbitOption1 $sunbit;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsSwishOption1 $swish;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsTwintOption1 $twint;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsUpiOption1 $upi;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1 $us_bank_account;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsWechatPayOption1 $wechat_pay;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsZipOption1 $zip;
}
