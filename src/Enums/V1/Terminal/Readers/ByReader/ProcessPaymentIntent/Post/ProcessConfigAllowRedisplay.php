<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Terminal\Readers\ByReader\ProcessPaymentIntent\Post;

enum ProcessConfigAllowRedisplay: string
{
    case Always = 'always';
    case Limited = 'limited';
    case Unspecified = 'unspecified';
}
