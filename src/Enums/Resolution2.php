<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Resolution2: string
{
    case Lost = 'lost';
    case Won = 'won';
}
