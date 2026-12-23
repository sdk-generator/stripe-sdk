<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodOptionsPixAmountIncludesIof: string
{
    case Always = 'always';
    case NeverModel = 'never';
}
