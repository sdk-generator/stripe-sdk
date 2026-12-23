<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodData;

enum UsBankAccountAccountType: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
