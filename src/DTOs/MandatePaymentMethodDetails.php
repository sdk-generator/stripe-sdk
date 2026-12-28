<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class MandatePaymentMethodDetails extends DTO
{
    public MandateAcssDebit $acss_debit;

    public stdClass $amazon_pay;

    public MandateAuBecsDebit $au_becs_debit;

    public MandateBacsDebit $bacs_debit;

    public MandateBlik $blik;

    public CardMandatePaymentMethodDetails $card;

    public stdClass $cashapp;

    public stdClass $kakao_pay;

    public stdClass $klarna;

    public stdClass $kr_card;

    public stdClass $link;

    public stdClass $naver_pay;

    public stdClass $nz_bank_account;

    public MandatePaypal $paypal;

    public MandatePayto $payto;

    public MandatePix $pix;

    public stdClass $revolut_pay;

    public MandateSepaDebit $sepa_debit;

    public stdClass $twint;

    #[Required, Length(max: 5000)]
    public string $type;

    public MandateUpi $upi;

    public MandateUsBankAccount $us_bank_account;
}
