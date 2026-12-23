<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Terminal\Readers\ByReader\ProcessSetupIntent;

enum PostAllowRedisplay: string
{
    case Always = 'always';
    case Limited = 'limited';
    case Unspecified = 'unspecified';
}
