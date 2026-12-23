<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Tax;

enum TransactionLineItemTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
}
