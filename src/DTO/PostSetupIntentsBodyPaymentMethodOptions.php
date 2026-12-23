<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class PostSetupIntentsBodyPaymentMethodOptions extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsAcssDebit $acss_debit;

    public stdClass $amazon_pay;

    public PostSetupIntentsBodyPaymentMethodOptionsBacsDebit $bacs_debit;

    public stdClass $bizum;

    public PostSetupIntentsBodyPaymentMethodOptionsBlik $blik;

    public PostSetupIntentsBodyPaymentMethodOptionsCard $card;

    public stdClass $card_present;

    public PostSetupIntentsBodyPaymentMethodOptionsKlarna $klarna;

    public stdClass $link;

    public PostSetupIntentsBodyPaymentMethodOptionsPaypal $paypal;

    public PostSetupIntentsBodyPaymentMethodOptionsPayto $payto;

    public PostSetupIntentsBodyPaymentMethodOptionsPix $pix;

    public PostSetupIntentsBodyPaymentMethodOptionsSepaDebit $sepa_debit;

    public PostSetupIntentsBodyPaymentMethodOptionsUpi $upi;

    public PostSetupIntentsBodyPaymentMethodOptionsUsBankAccount $us_bank_account;
}
