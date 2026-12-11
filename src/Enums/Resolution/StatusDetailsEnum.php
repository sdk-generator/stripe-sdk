<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Resolution;

/**
 * Represents what the user should do, if anything, to activate the Feature.
 *
 * Used by:
 * - treasury_financial_accounts_resource_toggles_setting_status_details.Resolution
 */
enum StatusDetailsEnum: string
{
    case ContactStripe = 'contact_stripe';
    case ProvideInformation = 'provide_information';
    case RemoveRestriction = 'remove_restriction';
}
