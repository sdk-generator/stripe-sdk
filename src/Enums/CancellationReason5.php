<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CancellationReason5: string
{
    case Lost = 'lost';
    case Stolen = 'stolen';
}
