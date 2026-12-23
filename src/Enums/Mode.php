<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Mode: string
{
    case Automatic = 'automatic';
    case Disabled = 'disabled';
}
