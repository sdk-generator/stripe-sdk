<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodOptionsSofortSetupFutureUsage: string
{
    case None = 'none';
    case OffSession = 'off_session';
}
