<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BankAccountAvailablePayoutMethods: string
{
    case Instant = 'instant';
    case Standard = 'standard';
}
