<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\Post\PaymentMethodOptions\AcssDebit\Option1;

enum MandateOptionsTransactionType: string
{
    case Business = 'business';
    case Personal = 'personal';
}
