<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SetupAttemptPaymentMethodDetails extends DTO
{
    public stdClass $acss_debit;

    public stdClass $amazon_pay;

    public stdClass $au_becs_debit;

    public stdClass $bacs_debit;

    public SetupAttemptPaymentMethodDetailsBancontact $bancontact;

    public SetupAttemptPaymentMethodDetailsBlik $blik;

    public stdClass $boleto;

    public SetupAttemptPaymentMethodDetailsCard $card;

    public SetupAttemptPaymentMethodDetailsCardPresent $card_present;

    public stdClass $cashapp;

    public SetupAttemptPaymentMethodDetailsIdeal $ideal;

    public stdClass $kakao_pay;

    public stdClass $klarna;

    public stdClass $kr_card;

    public stdClass $link;

    public SetupAttemptPaymentMethodDetailsNaverPay $naver_pay;

    public stdClass $nz_bank_account;

    public stdClass $paypal;

    public stdClass $payto;

    public SetupAttemptPaymentMethodDetailsPix $pix;

    public stdClass $revolut_pay;

    public stdClass $satispay;

    public stdClass $sepa_debit;

    public SetupAttemptPaymentMethodDetailsSofort $sofort;

    public stdClass $twint;

    #[Required, Length(max: 5000)]
    public string $type;

    public stdClass $upi;

    public stdClass $us_bank_account;
}
