<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentLinkBillingAddressCollection: string
{
    case Auto = 'auto';
    case Required = 'required';
}
