<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status42: string
{
    case Advancing = 'advancing';
    case InternalFailure = 'internal_failure';
    case Ready = 'ready';
}
