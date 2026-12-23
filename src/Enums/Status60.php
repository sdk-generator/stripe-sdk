<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status60: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Pending = 'pending';
    case Succeeded = 'succeeded';
}
