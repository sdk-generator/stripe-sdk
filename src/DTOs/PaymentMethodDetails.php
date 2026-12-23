<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetails extends DTO
{
    public PaymentMethodDetailsAchCreditTransfer $ach_credit_transfer;

    public PaymentMethodDetailsAchDebit $ach_debit;

    public PaymentMethodDetailsAcssDebit $acss_debit;

    public PaymentMethodDetailsAffirm $affirm;

    public PaymentMethodDetailsAfterpayClearpay $afterpay_clearpay;

    public PaymentMethodDetailsAlipay $alipay;

    public PaymentMethodDetailsAlma $alma;

    public PaymentMethodDetailsAmazonPay $amazon_pay;

    public PaymentMethodDetailsAuBecsDebit $au_becs_debit;

    public PaymentMethodDetailsBacsDebit $bacs_debit;

    public PaymentMethodDetailsBancontact $bancontact;

    public PaymentMethodDetailsBillie $billie;

    public PaymentMethodDetailsBizum $bizum;

    public PaymentMethodDetailsBlik $blik;

    public PaymentMethodDetailsBoleto $boleto;

    public PaymentMethodDetailsCard $card;

    public PaymentMethodDetailsCardPresent $card_present;

    public PaymentMethodDetailsCashapp $cashapp;

    public PaymentMethodDetailsCrypto $crypto;

    public stdClass $customer_balance;

    public PaymentMethodDetailsEps $eps;

    public PaymentMethodDetailsFpx $fpx;

    public PaymentMethodDetailsGiropay $giropay;

    public PaymentMethodDetailsGrabpay $grabpay;

    public PaymentMethodDetailsIdeal $ideal;

    public PaymentMethodDetailsInteracPresent $interac_present;

    public PaymentMethodDetailsKakaoPay $kakao_pay;

    public PaymentMethodDetailsKlarna $klarna;

    public PaymentMethodDetailsKonbini $konbini;

    public PaymentMethodDetailsKrCard $kr_card;

    public PaymentMethodDetailsLink $link;

    public stdClass $mb_way;

    public PaymentMethodDetailsMobilepay $mobilepay;

    public PaymentMethodDetailsMultibanco $multibanco;

    public PaymentMethodDetailsNaverPay $naver_pay;

    public PaymentMethodDetailsNzBankAccount $nz_bank_account;

    public PaymentMethodDetailsOxxo $oxxo;

    public PaymentMethodDetailsP24 $p24;

    public stdClass $pay_by_bank;

    public PaymentMethodDetailsPayco $payco;

    public PaymentMethodDetailsPaynow $paynow;

    public PaymentMethodDetailsPaypal $paypal;

    public stdClass $paypay;

    public PaymentMethodDetailsPayto $payto;

    public PaymentMethodDetailsPix $pix;

    public PaymentMethodDetailsPromptpay $promptpay;

    public PaymentMethodDetailsRevolutPay $revolut_pay;

    public PaymentMethodDetailsSamsungPay $samsung_pay;

    public PaymentMethodDetailsSatispay $satispay;

    public PaymentMethodDetailsScalapay $scalapay;

    public PaymentMethodDetailsSepaDebit $sepa_debit;

    public PaymentMethodDetailsSequra $sequra;

    public PaymentMethodDetailsSofort $sofort;

    public stdClass $stripe_account;

    public PaymentMethodDetailsSunbit $sunbit;

    public PaymentMethodDetailsSwish $swish;

    public PaymentMethodDetailsTwint $twint;

    #[Required, Length(max: 5000)]
    public string $type;

    public PaymentMethodDetailsUpi $upi;

    public PaymentMethodDetailsUsBankAccount $us_bank_account;

    public stdClass $wechat;

    public PaymentMethodDetailsWechatPay $wechat_pay;

    public stdClass $zip;
}
