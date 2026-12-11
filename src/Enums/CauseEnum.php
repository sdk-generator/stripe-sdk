<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The underlying cause of the Account becoming inactive.
 *
 * Used by:
 * - bank_connections_resource_account_status_details_api_resource_active_status_details.Cause
 */
enum CauseEnum: string
{
    case AccessExpired = 'access_expired';
    case InstitutionRequirement = 'institution_requirement';
    case Unspecified = 'unspecified';
}
