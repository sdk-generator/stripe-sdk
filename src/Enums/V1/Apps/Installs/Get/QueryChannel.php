<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Apps\Installs\Get;

enum QueryChannel: string
{
    case PrivateLive = 'private_live';
    case PrivateTest = 'private_test';
    case PublicModel = 'public';
    case Testing = 'testing';
}
