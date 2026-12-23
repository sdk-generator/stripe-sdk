<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Issuing;

enum SettlementStatus: string
{
    case Complete = 'complete';
    case Pending = 'pending';
}
