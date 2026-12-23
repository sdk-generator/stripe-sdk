<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status30: string
{
    case Canceled = 'canceled';
    case Delivered = 'delivered';
    case Failure = 'failure';
    case Pending = 'pending';
    case Returned = 'returned';
    case Shipped = 'shipped';
    case Submitted = 'submitted';
}
