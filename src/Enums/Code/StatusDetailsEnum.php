<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Code;

/**
 * Represents the reason why the status is `pending` or `restricted`.
 *
 * Used by:
 * - treasury_financial_accounts_resource_toggles_setting_status_details.Code
 */
enum StatusDetailsEnum: string
{
    case Activating = 'activating';
    case CapabilityNotRequested = 'capability_not_requested';
    case FinancialAccountClosed = 'financial_account_closed';
    case RejectedOther = 'rejected_other';
    case RejectedUnsupportedBusiness = 'rejected_unsupported_business';
    case RequirementsPastDue = 'requirements_past_due';
    case RequirementsPendingVerification = 'requirements_pending_verification';
    case RestrictedByPlatform = 'restricted_by_platform';
    case RestrictedOther = 'restricted_other';
}
