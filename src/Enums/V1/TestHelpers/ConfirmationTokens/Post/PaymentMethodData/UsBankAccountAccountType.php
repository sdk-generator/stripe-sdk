<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData;

enum UsBankAccountAccountType: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
