<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ProrationDiscounts: string
{
    case Included = 'included';
    case Itemized = 'itemized';
}
