<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type20: string
{
    case CustomLineItem = 'custom_line_item';
    case InvoiceLineItem = 'invoice_line_item';
}
