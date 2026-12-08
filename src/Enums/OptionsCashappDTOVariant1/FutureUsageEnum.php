<?php

declare(strict_types=1);

namespace StripeSDK\Enums\OptionsCashappDTOVariant1;

enum FutureUsageEnum: string
{
    case Empty_ = '';
    case None = 'none';
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
