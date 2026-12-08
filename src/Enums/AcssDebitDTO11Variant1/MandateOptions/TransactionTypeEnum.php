<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AcssDebitDTO11Variant1\MandateOptions;

enum TransactionTypeEnum: string
{
    case Business = 'business';
    case Personal = 'personal';
}
