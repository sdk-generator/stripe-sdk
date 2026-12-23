<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\BrandingSettings;

enum LogoType: string
{
    case File = 'file';
    case Url = 'url';
}
