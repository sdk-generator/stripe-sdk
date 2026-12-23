<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum DefaultValue: string
{
    case Disabled = 'disabled';
    case Enabled = 'enabled';
}
