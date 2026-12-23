<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentMethods\Post\Upi;

enum MandateOptionsAmountType: string
{
    case Fixed = 'fixed';
    case Maximum = 'maximum';
}
