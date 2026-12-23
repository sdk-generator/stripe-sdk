<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum OrderBy: string
{
    case Created = 'created';
    case EffectiveAt = 'effective_at';
}
