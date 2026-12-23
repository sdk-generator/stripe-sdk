<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingNetworkTokenDeviceType: string
{
    case Other = 'other';
    case Phone = 'phone';
    case Watch = 'watch';
}
