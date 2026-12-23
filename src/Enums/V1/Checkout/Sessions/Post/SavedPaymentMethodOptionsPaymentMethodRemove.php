<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post;

enum SavedPaymentMethodOptionsPaymentMethodRemove: string
{
    case Disabled = 'disabled';
    case Enabled = 'enabled';
}
