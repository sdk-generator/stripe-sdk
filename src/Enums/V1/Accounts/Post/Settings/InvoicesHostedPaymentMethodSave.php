<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Accounts\Post\Settings;

enum InvoicesHostedPaymentMethodSave: string
{
    case Always = 'always';
    case NeverModel = 'never';
    case Offer = 'offer';
}
