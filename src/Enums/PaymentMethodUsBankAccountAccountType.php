<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodUsBankAccountAccountType: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
