<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions;

enum PostRedirectOnCompletion: string
{
    case Always = 'always';
    case IfRequired = 'if_required';
    case NeverModel = 'never';
}
