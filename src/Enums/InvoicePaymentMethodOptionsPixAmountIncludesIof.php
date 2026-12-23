<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InvoicePaymentMethodOptionsPixAmountIncludesIof: string
{
    case Always = 'always';
    case NeverModel = 'never';
}
