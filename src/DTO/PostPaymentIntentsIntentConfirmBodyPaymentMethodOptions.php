<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptions extends DTO
{
    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsAcssDebitOption1 $acss_debit;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsAffirmOption1 $affirm;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsAfterpayClearpayOption1 $afterpay_clearpay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsAlipayOption1 $alipay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsAlmaOption1 $alma;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsAmazonPayOption1 $amazon_pay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsAuBecsDebitOption1 $au_becs_debit;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsBacsDebitOption1 $bacs_debit;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsBancontactOption1 $bancontact;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsBillieOption1 $billie;

    public string|stdClass $bizum;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsBlikOption1 $blik;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsBoletoOption1 $boleto;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1 $card;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardPresentOption1 $card_present;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCashappOption1 $cashapp;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCryptoOption1 $crypto;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCustomerBalanceOption1 $customer_balance;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsEpsOption1 $eps;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsFpxOption1 $fpx;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsGiropayOption1 $giropay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsGrabpayOption1 $grabpay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsIdealOption1 $ideal;

    public string|stdClass $interac_present;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsKakaoPayOption1 $kakao_pay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsKlarnaOption1 $klarna;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsKonbiniOption1 $konbini;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsKrCardOption1 $kr_card;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsLinkOption1 $link;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsMbWayOption1 $mb_way;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsMobilepayOption1 $mobilepay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsMultibancoOption1 $multibanco;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsNaverPayOption1 $naver_pay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsNzBankAccountOption1 $nz_bank_account;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsOxxoOption1 $oxxo;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsP24Option1 $p24;

    public string|stdClass $pay_by_bank;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsPaycoOption1 $payco;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsPaynowOption1 $paynow;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsPaypalOption1 $paypal;

    public string|stdClass $paypay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsPaytoOption1 $payto;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsPixOption1 $pix;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsPromptpayOption1 $promptpay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsRevolutPayOption1 $revolut_pay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsSamsungPayOption1 $samsung_pay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsSatispayOption1 $satispay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsScalapayOption1 $scalapay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsSepaDebitOption1 $sepa_debit;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsSequraOption1 $sequra;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsSofortOption1 $sofort;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsSunbitOption1 $sunbit;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsSwishOption1 $swish;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsTwintOption1 $twint;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUpiOption1 $upi;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1 $us_bank_account;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsWechatPayOption1 $wechat_pay;

    public string|PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsZipOption1 $zip;
}
