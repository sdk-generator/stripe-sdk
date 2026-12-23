<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentPagesCheckoutSessionSavedPaymentMethodOptionsPaymentMethodRemove: string
{
    case Disabled = 'disabled';
    case Enabled = 'enabled';
}
