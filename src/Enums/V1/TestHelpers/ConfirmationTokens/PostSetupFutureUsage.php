<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens;

enum PostSetupFutureUsage: string
{
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
