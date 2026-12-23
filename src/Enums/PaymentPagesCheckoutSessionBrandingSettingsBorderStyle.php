<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentPagesCheckoutSessionBrandingSettingsBorderStyle: string
{
    case Pill = 'pill';
    case Rectangular = 'rectangular';
    case Rounded = 'rounded';
}
