<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Checkout;

enum SessionRedirectOnCompletion: string
{
    case Always = 'always';
    case IfRequired = 'if_required';
    case NeverModel = 'never';
}
