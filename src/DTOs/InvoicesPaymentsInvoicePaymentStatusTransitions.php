<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InvoicesPaymentsInvoicePaymentStatusTransitions extends DTO
{
    public ?int $canceled_at;

    public ?int $paid_at;
}
