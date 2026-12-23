<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentBodyPaymentMethodOptions extends DTO
{
    public PostSetupIntentsIntentBodyPaymentMethodOptionsAcssDebit $acss_debit;

    public stdClass $amazon_pay;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsBacsDebit $bacs_debit;

    public stdClass $bizum;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsBlik $blik;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsCard $card;

    public stdClass $card_present;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsKlarna $klarna;

    public stdClass $link;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsPaypal $paypal;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsPayto $payto;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsPix $pix;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsSepaDebit $sepa_debit;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsUpi $upi;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccount $us_bank_account;
}
