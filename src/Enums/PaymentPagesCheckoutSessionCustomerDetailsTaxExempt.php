<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentPagesCheckoutSessionCustomerDetailsTaxExempt: string
{
    case Exempt = 'exempt';
    case None = 'none';
    case Reverse = 'reverse';
}
