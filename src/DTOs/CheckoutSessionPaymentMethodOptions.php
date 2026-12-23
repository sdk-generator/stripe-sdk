<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class CheckoutSessionPaymentMethodOptions extends DTO
{
    public CheckoutAcssDebitPaymentMethodOptions $acss_debit;

    public CheckoutAffirmPaymentMethodOptions $affirm;

    public CheckoutAfterpayClearpayPaymentMethodOptions $afterpay_clearpay;

    public CheckoutAlipayPaymentMethodOptions $alipay;

    public CheckoutAlmaPaymentMethodOptions $alma;

    public CheckoutAmazonPayPaymentMethodOptions $amazon_pay;

    public CheckoutAuBecsDebitPaymentMethodOptions $au_becs_debit;

    public CheckoutBacsDebitPaymentMethodOptions $bacs_debit;

    public CheckoutBancontactPaymentMethodOptions $bancontact;

    public CheckoutBilliePaymentMethodOptions $billie;

    public CheckoutBoletoPaymentMethodOptions $boleto;

    public CheckoutCardPaymentMethodOptions $card;

    public CheckoutCashappPaymentMethodOptions $cashapp;

    public CheckoutCustomerBalancePaymentMethodOptions $customer_balance;

    public CheckoutEpsPaymentMethodOptions $eps;

    public CheckoutFpxPaymentMethodOptions $fpx;

    public CheckoutGiropayPaymentMethodOptions $giropay;

    public CheckoutGrabPayPaymentMethodOptions $grabpay;

    public CheckoutIdealPaymentMethodOptions $ideal;

    public CheckoutKakaoPayPaymentMethodOptions $kakao_pay;

    public CheckoutKlarnaPaymentMethodOptions $klarna;

    public CheckoutKonbiniPaymentMethodOptions $konbini;

    public CheckoutKrCardPaymentMethodOptions $kr_card;

    public CheckoutLinkPaymentMethodOptions $link;

    public CheckoutMobilepayPaymentMethodOptions $mobilepay;

    public CheckoutMultibancoPaymentMethodOptions $multibanco;

    public CheckoutNaverPayPaymentMethodOptions $naver_pay;

    public CheckoutOxxoPaymentMethodOptions $oxxo;

    public CheckoutP24PaymentMethodOptions $p24;

    public CheckoutPaycoPaymentMethodOptions $payco;

    public CheckoutPaynowPaymentMethodOptions $paynow;

    public CheckoutPaypalPaymentMethodOptions $paypal;

    public CheckoutPaytoPaymentMethodOptions $payto;

    public CheckoutPixPaymentMethodOptions $pix;

    public CheckoutRevolutPayPaymentMethodOptions $revolut_pay;

    public CheckoutSamsungPayPaymentMethodOptions $samsung_pay;

    public CheckoutSatispayPaymentMethodOptions $satispay;

    public CheckoutScalapayPaymentMethodOptions $scalapay;

    public CheckoutSepaDebitPaymentMethodOptions $sepa_debit;

    public CheckoutSequraPaymentMethodOptions $sequra;

    public CheckoutSofortPaymentMethodOptions $sofort;

    public CheckoutSunbitPaymentMethodOptions $sunbit;

    public CheckoutSwishPaymentMethodOptions $swish;

    public CheckoutTwintPaymentMethodOptions $twint;

    public CheckoutUpiPaymentMethodOptions $upi;

    public CheckoutUsBankAccountPaymentMethodOptions $us_bank_account;

    public CheckoutWechatPayPaymentMethodOptions $wechat_pay;
}
