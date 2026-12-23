<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CheckoutAcssDebitMandateOptionsTransactionType: string
{
    case Business = 'business';
    case Personal = 'personal';
}
