<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodDetailsUsBankAccountAccountHolderType: string
{
    case Company = 'company';
    case Individual = 'individual';
}
