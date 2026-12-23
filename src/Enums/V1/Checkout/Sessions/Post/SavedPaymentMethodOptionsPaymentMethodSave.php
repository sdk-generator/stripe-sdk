<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post;

enum SavedPaymentMethodOptionsPaymentMethodSave: string
{
    case Disabled = 'disabled';
    case Enabled = 'enabled';
}
