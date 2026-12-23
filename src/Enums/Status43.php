<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status43: string
{
    case Failed = 'failed';
    case InProgress = 'in_progress';
    case Succeeded = 'succeeded';
}
