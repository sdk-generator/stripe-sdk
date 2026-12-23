<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Tax;

enum SettingsStatus: string
{
    case Active = 'active';
    case Pending = 'pending';
}
