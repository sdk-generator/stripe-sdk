<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CheckoutPixPaymentMethodOptionsAmountIncludesIof: string
{
    case Always = 'always';
    case NeverModel = 'never';
}
