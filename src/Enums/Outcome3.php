<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Outcome3: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Guaranteed = 'guaranteed';
}
