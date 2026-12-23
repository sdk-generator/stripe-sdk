<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PerformanceLocation: string
{
    case Optional = 'optional';
    case Required = 'required';
}
