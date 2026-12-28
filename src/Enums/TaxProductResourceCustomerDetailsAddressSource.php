<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxProductResourceCustomerDetailsAddressSource: string
{
    case Billing = 'billing';
    case Shipping = 'shipping';
}
