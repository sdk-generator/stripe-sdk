<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Post\PaymentMethodData\Upi;

enum MandateOptionsAmountType: string
{
    case Fixed = 'fixed';
    case Maximum = 'maximum';
}
