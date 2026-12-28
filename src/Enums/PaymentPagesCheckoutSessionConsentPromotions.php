<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentPagesCheckoutSessionConsentPromotions: string
{
    case OptIn = 'opt_in';
    case OptOut = 'opt_out';
}
