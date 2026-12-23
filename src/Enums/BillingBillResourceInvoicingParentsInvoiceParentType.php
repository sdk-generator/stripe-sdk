<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BillingBillResourceInvoicingParentsInvoiceParentType: string
{
    case QuoteDetails = 'quote_details';
    case SubscriptionDetails = 'subscription_details';
}
