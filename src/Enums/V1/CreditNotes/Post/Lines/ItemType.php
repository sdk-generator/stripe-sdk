<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\CreditNotes\Post\Lines;

enum ItemType: string
{
    case CustomLineItem = 'custom_line_item';
    case InvoiceLineItem = 'invoice_line_item';
}
