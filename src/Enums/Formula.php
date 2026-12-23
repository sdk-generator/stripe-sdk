<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Formula: string
{
    case Count = 'count';
    case Last = 'last';
    case Sum = 'sum';
}
