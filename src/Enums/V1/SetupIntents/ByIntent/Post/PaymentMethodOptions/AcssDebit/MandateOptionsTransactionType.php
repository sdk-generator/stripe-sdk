<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\AcssDebit;

enum MandateOptionsTransactionType: string
{
    case Business = 'business';
    case Personal = 'personal';
}
