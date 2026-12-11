<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Whether the credit references a pending invoice item or one or more invoice line items on an invoice.
 *
 * Used by:
 * - invoice_item_proration_credited_items.Type
 */
enum CreditedItemsEnum: string
{
    case InvoiceItem = 'invoice_item';
    case InvoiceLineItems = 'invoice_line_items';
}
