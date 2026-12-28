<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TransactionType: string
{
    case Capture = 'capture';
    case Refund = 'refund';
}
