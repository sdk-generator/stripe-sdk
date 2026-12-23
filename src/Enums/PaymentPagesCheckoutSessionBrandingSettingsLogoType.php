<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentPagesCheckoutSessionBrandingSettingsLogoType: string
{
    case File = 'file';
    case Url = 'url';
}
