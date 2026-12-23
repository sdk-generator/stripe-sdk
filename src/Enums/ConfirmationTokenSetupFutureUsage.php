<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ConfirmationTokenSetupFutureUsage: string
{
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
