<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InvoiceItemProrationCreditedItemsType: string
{
    case InvoiceItem = 'invoice_item';
    case InvoiceLineItems = 'invoice_line_items';
}
