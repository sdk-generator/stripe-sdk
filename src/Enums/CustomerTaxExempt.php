<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CustomerTaxExempt: string
{
    case Exempt = 'exempt';
    case None = 'none';
    case Reverse = 'reverse';
}
