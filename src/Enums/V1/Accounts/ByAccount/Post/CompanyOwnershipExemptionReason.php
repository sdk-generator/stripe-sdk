<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Accounts\ByAccount\Post;

enum CompanyOwnershipExemptionReason: string
{
    case Valuee3b0c44298fc = '';
    case QualifiedEntityExceedsOwnershipThreshold = 'qualified_entity_exceeds_ownership_threshold';
    case QualifiesAsFinancialInstitution = 'qualifies_as_financial_institution';
}
