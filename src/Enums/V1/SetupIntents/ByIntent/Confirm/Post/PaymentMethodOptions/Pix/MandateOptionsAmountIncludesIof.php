<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix;

enum MandateOptionsAmountIncludesIof: string
{
    case Always = 'always';
    case NeverModel = 'never';
}
