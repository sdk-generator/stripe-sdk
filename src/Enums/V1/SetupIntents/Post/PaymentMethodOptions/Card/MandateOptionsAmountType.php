<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\Post\PaymentMethodOptions\Card;

enum MandateOptionsAmountType: string
{
    case Fixed = 'fixed';
    case Maximum = 'maximum';
}
