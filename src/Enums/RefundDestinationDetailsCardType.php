<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RefundDestinationDetailsCardType: string
{
    case Pending = 'pending';
    case Refund = 'refund';
    case Reversal = 'reversal';
}
