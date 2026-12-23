<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\Card\Option1;

enum MandateOptionsAmountType: string
{
    case Fixed = 'fixed';
    case Maximum = 'maximum';
}
