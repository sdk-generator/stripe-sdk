<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Checkout;

enum SessionBillingAddressCollection: string
{
    case Auto = 'auto';
    case Required = 'required';
}
