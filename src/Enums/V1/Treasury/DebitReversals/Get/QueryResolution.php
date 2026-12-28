<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Treasury\DebitReversals\Get;

enum QueryResolution: string
{
    case Lost = 'lost';
    case Won = 'won';
}
