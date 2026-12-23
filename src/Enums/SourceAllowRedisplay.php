<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SourceAllowRedisplay: string
{
    case Always = 'always';
    case Limited = 'limited';
    case Unspecified = 'unspecified';
}
