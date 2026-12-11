<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of parent that generated this line item
 *
 * Used by:
 * - billing_bill_resource_invoicing_lines_parents_invoice_line_item_parent.Type
 */
enum LineItemParentEnum: string
{
    case InvoiceItemDetails = 'invoice_item_details';
    case SubscriptionItemDetails = 'subscription_item_details';
}
