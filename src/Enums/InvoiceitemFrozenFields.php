<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InvoiceitemFrozenFields: string
{
    case Discounts = 'discounts';
    case Pricing = 'pricing';
    case Quantity = 'quantity';
}
