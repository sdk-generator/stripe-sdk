<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BankConnectionsResourceAccountStatusDetailsApiResourceActiveStatusDetailsCause: string
{
    case AccessExpired = 'access_expired';
    case InstitutionRequirement = 'institution_requirement';
    case Unspecified = 'unspecified';
}
