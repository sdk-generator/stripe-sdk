<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\BySubscription\Pause;

enum PostInvoicingBehavior: string
{
    case Invoice = 'invoice';
    case PendingInvoiceItem = 'pending_invoice_item';
}
