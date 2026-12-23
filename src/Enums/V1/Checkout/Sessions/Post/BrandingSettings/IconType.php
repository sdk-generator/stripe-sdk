<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\BrandingSettings;

enum IconType: string
{
    case File = 'file';
    case Url = 'url';
}
