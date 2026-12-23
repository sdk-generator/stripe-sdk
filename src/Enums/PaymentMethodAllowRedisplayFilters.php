<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodAllowRedisplayFilters: string
{
    case Always = 'always';
    case Limited = 'limited';
    case Unspecified = 'unspecified';
}
