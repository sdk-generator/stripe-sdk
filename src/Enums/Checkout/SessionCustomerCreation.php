<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Checkout;

enum SessionCustomerCreation: string
{
    case Always = 'always';
    case IfRequired = 'if_required';
}
