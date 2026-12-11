<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the invoice, one of `draft`, `open`, `paid`, `uncollectible`, or `void`. [Learn more](https://docs.stripe.com/billing/invoices/workflow#workflow-overview)
 *
 * Used by:
 * - invoice.Status
 * - V1.Invoices.Get.Query.Status
 */
enum InvoiceEnum: string
{
    case Draft = 'draft';
    case Open = 'open';
    case Paid = 'paid';
    case Uncollectible = 'uncollectible';
    case Void_ = 'void';
}
