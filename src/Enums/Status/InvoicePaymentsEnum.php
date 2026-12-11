<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Used by:
 * - V1.InvoicePayments.Get.Query.Status
 */
enum InvoicePaymentsEnum: string
{
    case Canceled = 'canceled';
    case Open = 'open';
    case Paid = 'paid';
}
