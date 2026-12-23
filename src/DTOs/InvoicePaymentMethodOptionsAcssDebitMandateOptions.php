<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TransactionType;

final class InvoicePaymentMethodOptionsAcssDebitMandateOptions extends DTO
{
    public ?TransactionType $transaction_type;
}
