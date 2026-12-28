<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAcssDebitMandateOptionsTransactionType;

final class InvoicePaymentMethodOptionsAcssDebitMandateOptions extends DTO
{
    public ?CheckoutAcssDebitMandateOptionsTransactionType $transaction_type;
}
