<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Checkout;

enum SessionOriginContext: string
{
    case MobileApp = 'mobile_app';
    case Web = 'web';
}
