<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks;

enum PostBillingAddressCollection: string
{
    case Auto = 'auto';
    case Required = 'required';
}
