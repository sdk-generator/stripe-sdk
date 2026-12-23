<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CvcCheck: string
{
    case Fail = 'fail';
    case Pass = 'pass';
    case Unavailable = 'unavailable';
    case Unchecked = 'unchecked';
}
