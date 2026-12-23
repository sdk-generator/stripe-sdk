<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsBodyPaymentMethodOptions extends DTO
{
    public string|PostPaymentIntentsBodyPaymentMethodOptionsAcssDebitOption1 $acss_debit;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsAffirmOption1 $affirm;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsAfterpayClearpayOption1 $afterpay_clearpay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsAlipayOption1 $alipay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsAlmaOption1 $alma;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsAmazonPayOption1 $amazon_pay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsAuBecsDebitOption1 $au_becs_debit;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsBacsDebitOption1 $bacs_debit;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsBancontactOption1 $bancontact;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsBillieOption1 $billie;

    public string|stdClass $bizum;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsBlikOption1 $blik;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsBoletoOption1 $boleto;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsCardOption1 $card;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsCardPresentOption1 $card_present;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsCashappOption1 $cashapp;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsCryptoOption1 $crypto;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsCustomerBalanceOption1 $customer_balance;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsEpsOption1 $eps;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsFpxOption1 $fpx;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsGiropayOption1 $giropay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsGrabpayOption1 $grabpay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsIdealOption1 $ideal;

    public string|stdClass $interac_present;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsKakaoPayOption1 $kakao_pay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsKlarnaOption1 $klarna;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsKonbiniOption1 $konbini;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsKrCardOption1 $kr_card;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsLinkOption1 $link;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsMbWayOption1 $mb_way;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsMobilepayOption1 $mobilepay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsMultibancoOption1 $multibanco;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsNaverPayOption1 $naver_pay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsNzBankAccountOption1 $nz_bank_account;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsOxxoOption1 $oxxo;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsP24Option1 $p24;

    public string|stdClass $pay_by_bank;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsPaycoOption1 $payco;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsPaynowOption1 $paynow;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsPaypalOption1 $paypal;

    public string|stdClass $paypay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsPaytoOption1 $payto;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsPixOption1 $pix;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsPromptpayOption1 $promptpay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsRevolutPayOption1 $revolut_pay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsSamsungPayOption1 $samsung_pay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsSatispayOption1 $satispay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsScalapayOption1 $scalapay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsSepaDebitOption1 $sepa_debit;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsSequraOption1 $sequra;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsSofortOption1 $sofort;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsSunbitOption1 $sunbit;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsSwishOption1 $swish;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsTwintOption1 $twint;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsUpiOption1 $upi;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1 $us_bank_account;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsWechatPayOption1 $wechat_pay;

    public string|PostPaymentIntentsBodyPaymentMethodOptionsZipOption1 $zip;
}
