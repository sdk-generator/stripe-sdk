<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CustomerTaxLocationSource: string
{
    case BillingAddress = 'billing_address';
    case IpAddress = 'ip_address';
    case PaymentMethod = 'payment_method';
    case ShippingDestination = 'shipping_destination';
}
