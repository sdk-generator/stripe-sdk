<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\Get;

enum QueryStatus: string
{
    case Draft = 'draft';
    case Open = 'open';
    case Paid = 'paid';
    case Uncollectible = 'uncollectible';
    case VoidModel = 'void';
}
