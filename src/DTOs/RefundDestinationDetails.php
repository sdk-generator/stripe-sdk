<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RefundDestinationDetails extends DTO
{
    public stdClass $affirm;

    public stdClass $afterpay_clearpay;

    public stdClass $alipay;

    public stdClass $alma;

    public stdClass $amazon_pay;

    public stdClass $au_bank_transfer;

    public RefundDestinationDetailsBlik $blik;

    public RefundDestinationDetailsBrBankTransfer $br_bank_transfer;

    public RefundDestinationDetailsCard $card;

    public stdClass $cashapp;

    public RefundDestinationDetailsCrypto $crypto;

    public stdClass $customer_cash_balance;

    public stdClass $eps;

    public RefundDestinationDetailsEuBankTransfer $eu_bank_transfer;

    public RefundDestinationDetailsGbBankTransfer $gb_bank_transfer;

    public stdClass $giropay;

    public stdClass $grabpay;

    public RefundDestinationDetailsJpBankTransfer $jp_bank_transfer;

    public stdClass $klarna;

    public RefundDestinationDetailsMbWay $mb_way;

    public RefundDestinationDetailsMultibanco $multibanco;

    public RefundDestinationDetailsMxBankTransfer $mx_bank_transfer;

    public stdClass $nz_bank_transfer;

    public RefundDestinationDetailsP24 $p24;

    public stdClass $paynow;

    public RefundDestinationDetailsPaypal $paypal;

    public stdClass $pix;

    public stdClass $revolut;

    public stdClass $scalapay;

    public stdClass $sofort;

    public RefundDestinationDetailsSwish $swish;

    public RefundDestinationDetailsThBankTransfer $th_bank_transfer;

    public stdClass $twint;

    #[Required, Length(max: 5000)]
    public string $type;

    public RefundDestinationDetailsUsBankTransfer $us_bank_transfer;

    public stdClass $wechat_pay;

    public stdClass $zip;
}
