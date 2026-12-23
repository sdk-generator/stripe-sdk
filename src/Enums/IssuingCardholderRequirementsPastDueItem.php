<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingCardholderRequirementsPastDueItem: string
{
    case CompanyTaxId = 'company.tax_id';
    case IndividualCardIssuingUserTermsAcceptanceDate = 'individual.card_issuing.user_terms_acceptance.date';
    case IndividualCardIssuingUserTermsAcceptanceIp = 'individual.card_issuing.user_terms_acceptance.ip';
    case IndividualDobDay = 'individual.dob.day';
    case IndividualDobMonth = 'individual.dob.month';
    case IndividualDobYear = 'individual.dob.year';
    case IndividualFirstName = 'individual.first_name';
    case IndividualLastName = 'individual.last_name';
    case IndividualVerificationDocument = 'individual.verification.document';
}
