<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TreasuryFinancialAccountsResourceTogglesSettingStatusDetailsResolution: string
{
    case ContactStripe = 'contact_stripe';
    case ProvideInformation = 'provide_information';
    case RemoveRestriction = 'remove_restriction';
}
