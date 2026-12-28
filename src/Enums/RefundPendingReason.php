<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RefundPendingReason: string
{
    case ChargePending = 'charge_pending';
    case InsufficientFunds = 'insufficient_funds';
    case Processing = 'processing';
}
