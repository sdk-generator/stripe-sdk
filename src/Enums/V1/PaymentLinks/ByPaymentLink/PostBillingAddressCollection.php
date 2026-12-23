<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink;

enum PostBillingAddressCollection: string
{
    case Auto = 'auto';
    case Required = 'required';
}
