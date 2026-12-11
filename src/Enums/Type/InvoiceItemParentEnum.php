<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of parent that generated this invoice item
 *
 * Used by:
 * - billing_bill_resource_invoice_item_parents_invoice_item_parent.Type
 */
enum InvoiceItemParentEnum: string
{
    case SubscriptionDetails = 'subscription_details';
}
