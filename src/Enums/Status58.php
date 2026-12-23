<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status58: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Pending = 'pending';
    case Succeeded = 'succeeded';
}
