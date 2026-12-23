<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class SubscriptionsResourcePaymentMethodOptions extends DTO
{
    public ?InvoicePaymentMethodOptionsAcssDebit $acss_debit;

    public ?InvoicePaymentMethodOptionsBancontact $bancontact;

    public ?SubscriptionPaymentMethodOptionsBillie $billie;

    public ?SubscriptionPaymentMethodOptionsBlik $blik;

    public ?SubscriptionPaymentMethodOptionsCard $card;

    public ?InvoicePaymentMethodOptionsCustomerBalance $customer_balance;

    public ?stdClass $konbini;

    public ?InvoicePaymentMethodOptionsPayto $payto;

    public ?SubscriptionPaymentMethodOptionsPix $pix;

    public ?stdClass $sepa_debit;

    public ?InvoicePaymentMethodOptionsUpi $upi;

    public ?InvoicePaymentMethodOptionsUsBankAccount $us_bank_account;
}
