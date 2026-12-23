<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum MandateAcssDebitTransactionType: string
{
    case Business = 'business';
    case Personal = 'personal';
}
