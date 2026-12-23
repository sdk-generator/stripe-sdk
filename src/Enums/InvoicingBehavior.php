<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InvoicingBehavior: string
{
    case Invoice = 'invoice';
    case PendingInvoiceItem = 'pending_invoice_item';
}
