<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\Pix;

enum MandateOptionsAmountType: string
{
    case Fixed = 'fixed';
    case Maximum = 'maximum';
}
