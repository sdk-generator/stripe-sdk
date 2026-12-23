<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status61: string
{
    case Canceled = 'canceled';
    case Completed = 'completed';
    case Processing = 'processing';
}
