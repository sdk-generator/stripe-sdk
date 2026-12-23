<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Apps;

enum InstallChannel: string
{
    case PrivateLive = 'private_live';
    case PrivateTest = 'private_test';
    case PublicModel = 'public';
    case Review = 'review';
    case Testing = 'testing';
}
