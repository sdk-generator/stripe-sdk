<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicePaymentMethodOptionsAcssDebitMandateOptionsTransactionType;

final class InvoicePaymentMethodOptionsAcssDebitMandateOptions extends DTO
{
    public ?InvoicePaymentMethodOptionsAcssDebitMandateOptionsTransactionType $transaction_type;
}
