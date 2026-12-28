<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CreditNoteLineItemType: string
{
    case CustomLineItem = 'custom_line_item';
    case InvoiceLineItem = 'invoice_line_item';
}
