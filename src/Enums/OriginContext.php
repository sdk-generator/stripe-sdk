<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum OriginContext: string
{
    case MobileApp = 'mobile_app';
    case Web = 'web';
}
