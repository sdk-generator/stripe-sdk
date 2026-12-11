<?php

declare(strict_types=1);

namespace StripeSDK\Enums\OwnershipExemptionReason;

/**
 * Used by:
 * - V1.Accounts.Post.Company.Ownership_exemption_reason
 * - V1.Accounts.ByAccount.Post.Company.Ownership_exemption_reason
 * - V1.Tokens.Post.Account.Company.Ownership_exemption_reason
 */
enum AccountsCompanyEnum: string
{
    case Empty_ = '';
    case QualifiedEntityExceedsOwnershipThreshold = 'qualified_entity_exceeds_ownership_threshold';
    case QualifiesAsFinancialInstitution = 'qualifies_as_financial_institution';
}
