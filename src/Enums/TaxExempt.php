<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxExempt: string
{
    case Exempt = 'exempt';
    case None = 'none';
    case Reverse = 'reverse';
}
