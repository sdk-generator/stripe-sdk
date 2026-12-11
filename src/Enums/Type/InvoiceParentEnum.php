<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of parent that generated this invoice
 *
 * Used by:
 * - billing_bill_resource_invoicing_parents_invoice_parent.Type
 */
enum InvoiceParentEnum: string
{
    case QuoteDetails = 'quote_details';
    case SubscriptionDetails = 'subscription_details';
}
