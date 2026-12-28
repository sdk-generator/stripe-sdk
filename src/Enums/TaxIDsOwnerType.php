<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxIDsOwnerType: string
{
    case Account = 'account';
    case Application = 'application';
    case Customer = 'customer';
    case SelfModel = 'self';
}
