<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type64: string
{
    case Pending = 'pending';
    case Refund = 'refund';
    case Reversal = 'reversal';
}
