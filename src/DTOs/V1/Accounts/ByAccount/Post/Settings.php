<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\{
    BacsDebitPayments, Branding, CardIssuing, CardPayments, Invoices, Payments, Payouts, PaypayPayments,
    SepaDebitPayments, Treasury
};

final class Settings extends DTO
{
    public BacsDebitPayments $bacs_debit_payments;

    public Branding $branding;

    public CardIssuing $card_issuing;

    public CardPayments $card_payments;

    public Invoices $invoices;

    public Payments $payments;

    public Payouts $payouts;

    public PaypayPayments $paypay_payments;

    public SepaDebitPayments $sepa_debit_payments;

    public Treasury $treasury;
}
