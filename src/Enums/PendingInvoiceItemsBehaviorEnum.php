<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * How to handle pending invoice items on invoice creation. Defaults to `exclude` if the parameter is omitted.
 *
 * Used by:
 * - V1.Invoices.Post.Pending_invoice_items_behavior
 */
enum PendingInvoiceItemsBehaviorEnum: string
{
    case Exclude = 'exclude';
    case Include_ = 'include';
}
