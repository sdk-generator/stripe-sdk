<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodDetailsAchDebitAccountHolderType: string
{
    case Company = 'company';
    case Individual = 'individual';
}
