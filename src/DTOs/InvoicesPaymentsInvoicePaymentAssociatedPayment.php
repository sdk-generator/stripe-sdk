<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicesPaymentsInvoicePaymentAssociatedPaymentType;

final class InvoicesPaymentsInvoicePaymentAssociatedPayment extends DTO
{
    public string|Charge $charge;

    public string|PaymentIntent $payment_intent;

    public string|PaymentRecord $payment_record;

    #[Required]
    public InvoicesPaymentsInvoicePaymentAssociatedPaymentType $type;
}
