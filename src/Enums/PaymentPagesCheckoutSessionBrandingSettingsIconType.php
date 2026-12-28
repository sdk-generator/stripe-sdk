<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentPagesCheckoutSessionBrandingSettingsIconType: string
{
    case File = 'file';
    case Url = 'url';
}
