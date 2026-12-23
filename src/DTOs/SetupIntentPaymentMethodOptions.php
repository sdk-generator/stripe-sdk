<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class SetupIntentPaymentMethodOptions extends DTO
{
    public stdClass $acss_debit;

    public stdClass $amazon_pay;

    public stdClass $bacs_debit;

    public stdClass $bizum;

    public stdClass $blik;

    public stdClass $card;

    public stdClass $card_present;

    public stdClass $klarna;

    public stdClass $link;

    public stdClass $paypal;

    public stdClass $payto;

    public stdClass $pix;

    public stdClass $sepa_debit;

    public stdClass $upi;

    public stdClass $us_bank_account;
}
