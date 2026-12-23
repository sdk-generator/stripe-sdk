<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Tax\Calculations\Post;

enum CustomerDetailsAddressSource: string
{
    case Billing = 'billing';
    case Shipping = 'shipping';
}
