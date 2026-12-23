<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\AcssDebit\Option1;

enum MandateOptionsTransactionType: string
{
    case Business = 'business';
    case Personal = 'personal';
}
