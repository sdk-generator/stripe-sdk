<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CaptureMethod4: string
{
    case Manual = 'manual';
    case ManualPreferred = 'manual_preferred';
}
