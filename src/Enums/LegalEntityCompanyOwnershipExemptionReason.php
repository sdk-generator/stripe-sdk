<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum LegalEntityCompanyOwnershipExemptionReason: string
{
    case QualifiedEntityExceedsOwnershipThreshold = 'qualified_entity_exceeds_ownership_threshold';
    case QualifiesAsFinancialInstitution = 'qualifies_as_financial_institution';
}
