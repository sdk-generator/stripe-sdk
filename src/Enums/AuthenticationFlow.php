<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AuthenticationFlow: string
{
    case Challenge = 'challenge';
    case Frictionless = 'frictionless';
}
