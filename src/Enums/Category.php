<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Category: string
{
    case Paid = 'paid';
    case Promotional = 'promotional';
}
