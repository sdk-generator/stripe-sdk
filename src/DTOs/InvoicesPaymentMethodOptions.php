<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class InvoicesPaymentMethodOptions extends DTO
{
    public ?InvoicePaymentMethodOptionsAcssDebit $acss_debit;

    public ?InvoicePaymentMethodOptionsBancontact $bancontact;

    public ?InvoicePaymentMethodOptionsBillie $billie;

    public ?stdClass $blik;

    public ?InvoicePaymentMethodOptionsCard $card;

    public ?InvoicePaymentMethodOptionsCustomerBalance $customer_balance;

    public ?stdClass $konbini;

    public ?InvoicePaymentMethodOptionsPayto $payto;

    public ?InvoicePaymentMethodOptionsPix $pix;

    public ?stdClass $sepa_debit;

    public ?InvoicePaymentMethodOptionsUpi $upi;

    public ?InvoicePaymentMethodOptionsUsBankAccount $us_bank_account;
}
