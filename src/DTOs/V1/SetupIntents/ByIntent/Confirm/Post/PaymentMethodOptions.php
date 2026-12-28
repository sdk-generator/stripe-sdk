<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\{
    AcssDebit, BacsDebit, Blik, Card, Klarna, Paypal, Payto, Pix, SepaDebit, Upi, UsBankAccount
};

final class PaymentMethodOptions extends DTO
{
    public AcssDebit $acss_debit;

    public stdClass $amazon_pay;

    public BacsDebit $bacs_debit;

    public stdClass $bizum;

    public Blik $blik;

    public Card $card;

    public stdClass $card_present;

    public Klarna $klarna;

    public stdClass $link;

    public Paypal $paypal;

    public Payto $payto;

    public Pix $pix;

    public SepaDebit $sepa_debit;

    public Upi $upi;

    public UsBankAccount $us_bank_account;
}
