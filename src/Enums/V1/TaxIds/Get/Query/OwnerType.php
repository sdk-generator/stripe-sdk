<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\TaxIds\Get\Query;

enum OwnerType: string
{
    case Account = 'account';
    case Application = 'application';
    case Customer = 'customer';
    case SelfModel = 'self';
}
