<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Sourcing: string
{
    case Destination = 'destination';
    case Origin = 'origin';
    case Performance = 'performance';
}
