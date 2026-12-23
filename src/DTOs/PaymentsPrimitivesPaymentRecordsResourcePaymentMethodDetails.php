<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodDetails extends DTO
{
    public PaymentMethodDetailsAchCreditTransfer $ach_credit_transfer;

    public PaymentMethodDetailsAchDebit $ach_debit;

    public PaymentMethodDetailsPaymentRecordAcssDebit $acss_debit;

    public PaymentMethodDetailsPaymentRecordAffirm $affirm;

    public PaymentMethodDetailsPaymentRecordAfterpayClearpay $afterpay_clearpay;

    public PaymentMethodDetailsPaymentRecordAlipay $alipay;

    public PaymentMethodDetailsPaymentRecordAlma $alma;

    public PaymentMethodDetailsPaymentRecordAmazonPay $amazon_pay;

    public PaymentMethodDetailsPaymentRecordAuBecsDebit $au_becs_debit;

    public PaymentMethodDetailsPaymentRecordBacsDebit $bacs_debit;

    public PaymentMethodDetailsPaymentRecordBancontact $bancontact;

    public PaymentMethodDetailsPaymentRecordBillie $billie;

    public ?PaymentsPrimitivesPaymentRecordsResourceBillingDetails $billing_details;

    public PaymentMethodDetailsPaymentRecordBizum $bizum;

    public PaymentMethodDetailsPaymentRecordBlik $blik;

    public PaymentMethodDetailsPaymentRecordBoleto $boleto;

    public PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetails $card;

    public PaymentMethodDetailsCardPresent $card_present;

    public PaymentMethodDetailsPaymentRecordCashapp $cashapp;

    public PaymentMethodDetailsCrypto $crypto;

    public PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCustomDetails $custom;

    public stdClass $customer_balance;

    public PaymentMethodDetailsPaymentRecordEps $eps;

    public PaymentMethodDetailsFpx $fpx;

    public PaymentMethodDetailsPaymentRecordGiropay $giropay;

    public PaymentMethodDetailsGrabpay $grabpay;

    public PaymentMethodDetailsPaymentRecordIdeal $ideal;

    public PaymentMethodDetailsInteracPresent $interac_present;

    public PaymentMethodDetailsPaymentRecordKakaoPay $kakao_pay;

    public PaymentMethodDetailsPaymentRecordKlarna $klarna;

    public PaymentMethodDetailsPaymentRecordKonbini $konbini;

    public PaymentMethodDetailsKrCard $kr_card;

    public PaymentMethodDetailsPaymentRecordLink $link;

    public stdClass $mb_way;

    public PaymentMethodDetailsPaymentRecordMobilepay $mobilepay;

    public PaymentMethodDetailsPaymentRecordMomo $momo;

    public PaymentMethodDetailsPaymentRecordMultibanco $multibanco;

    public PaymentMethodDetailsPaymentRecordNaverPay $naver_pay;

    public PaymentMethodDetailsPaymentRecordNzBankAccount $nz_bank_account;

    public PaymentMethodDetailsPaymentRecordOxxo $oxxo;

    public PaymentMethodDetailsPaymentRecordP24 $p24;

    public stdClass $pay_by_bank;

    public PaymentMethodDetailsPaymentRecordPayco $payco;

    #[Length(max: 5000), NullableField]
    public ?string $payment_method;

    public PaymentMethodDetailsPaymentRecordPaynow $paynow;

    public PaymentMethodDetailsPaypal $paypal;

    public stdClass $paypay;

    public PaymentMethodDetailsPaymentRecordPayto $payto;

    public PaymentMethodDetailsPaymentRecordPix $pix;

    public PaymentMethodDetailsPaymentRecordPromptpay $promptpay;

    public PaymentMethodDetailsPaymentRecordRevolutPay $revolut_pay;

    public PaymentMethodDetailsPaymentRecordSamsungPay $samsung_pay;

    public PaymentMethodDetailsPaymentRecordSatispay $satispay;

    public PaymentMethodDetailsPaymentRecordScalapay $scalapay;

    public PaymentMethodDetailsPaymentRecordSepaDebit $sepa_debit;

    public PaymentMethodDetailsPaymentRecordSequra $sequra;

    public PaymentMethodDetailsPaymentRecordSofort $sofort;

    public stdClass $stripe_account;

    public PaymentMethodDetailsPaymentRecordSunbit $sunbit;

    public PaymentMethodDetailsPaymentRecordSwish $swish;

    public PaymentMethodDetailsPaymentRecordTwint $twint;

    #[Required, Length(max: 5000)]
    public string $type;

    public PaymentMethodDetailsPaymentRecordUpi $upi;

    public PaymentMethodDetailsPaymentRecordUsBankAccount $us_bank_account;

    public stdClass $wechat;

    public PaymentMethodDetailsPaymentRecordWechatPay $wechat_pay;

    public stdClass $zip;
}
