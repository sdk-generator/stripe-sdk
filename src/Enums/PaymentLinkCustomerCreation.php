<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentLinkCustomerCreation: string
{
    case Always = 'always';
    case IfRequired = 'if_required';
}
