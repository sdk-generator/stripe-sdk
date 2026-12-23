<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Channel2: string
{
    case PrivateLive = 'private_live';
    case PrivateTest = 'private_test';
    case PublicModel = 'public';
    case Testing = 'testing';
}
