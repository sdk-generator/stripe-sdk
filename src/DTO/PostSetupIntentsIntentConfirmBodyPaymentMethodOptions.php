<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptions extends DTO
{
    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsAcssDebit $acss_debit;

    public stdClass $amazon_pay;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsBacsDebit $bacs_debit;

    public stdClass $bizum;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsBlik $blik;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsCard $card;

    public stdClass $card_present;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsKlarna $klarna;

    public stdClass $link;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsPaypal $paypal;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsPayto $payto;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsPix $pix;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsSepaDebit $sepa_debit;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUpi $upi;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccount $us_bank_account;
}
