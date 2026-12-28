<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BillingBillResourceInvoicingTaxesTaxTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
}
