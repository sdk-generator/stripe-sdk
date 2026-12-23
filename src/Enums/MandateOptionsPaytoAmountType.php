<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum MandateOptionsPaytoAmountType: string
{
    case Fixed = 'fixed';
    case Maximum = 'maximum';
}
