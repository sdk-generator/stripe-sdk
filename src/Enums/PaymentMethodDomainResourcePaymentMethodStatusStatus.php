<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodDomainResourcePaymentMethodStatusStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}
