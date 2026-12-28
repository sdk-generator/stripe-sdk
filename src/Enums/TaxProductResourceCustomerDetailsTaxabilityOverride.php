<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxProductResourceCustomerDetailsTaxabilityOverride: string
{
    case CustomerExempt = 'customer_exempt';
    case None = 'none';
    case ReverseCharge = 'reverse_charge';
}
