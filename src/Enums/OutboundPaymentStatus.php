<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum OutboundPaymentStatus: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Posted = 'posted';
    case Processing = 'processing';
    case Returned = 'returned';
}
