<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodCardRegulatedStatus: string
{
    case Regulated = 'regulated';
    case Unregulated = 'unregulated';
}
