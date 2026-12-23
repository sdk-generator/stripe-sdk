<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status20: string
{
    case Draft = 'draft';
    case Open = 'open';
    case Paid = 'paid';
    case Uncollectible = 'uncollectible';
    case VoidModel = 'void';
}
