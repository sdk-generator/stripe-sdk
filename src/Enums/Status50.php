<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status50: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Processing = 'processing';
    case Succeeded = 'succeeded';
}
