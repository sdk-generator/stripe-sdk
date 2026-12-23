<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData;

enum UsBankAccountAccountHolderType: string
{
    case Company = 'company';
    case Individual = 'individual';
}
