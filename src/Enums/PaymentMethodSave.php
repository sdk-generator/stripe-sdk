<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodSave: string
{
    case Disabled = 'disabled';
    case Enabled = 'enabled';
}
