<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The data source used to infer the customer's location.
 *
 * Used by:
 * - customer_tax_location.Source
 */
enum SourceEnum: string
{
    case BillingAddress = 'billing_address';
    case IpAddress = 'ip_address';
    case PaymentMethod = 'payment_method';
    case ShippingDestination = 'shipping_destination';
}
