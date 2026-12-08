<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EnhancedEvidenceDTOVariant1;

/**
 * visa_compelling_evidence3
 */
final class Evidence3DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\EnhancedEvidenceDTOVariant1\VisaCompellingEvidence3\DisputedTransactionDTO $disputed_transaction;
    public \StripeSDK\Collections\EnhancedEvidenceDTOVariant1\VisaCompellingEvidence3\UndisputedTransactionsCollection $prior_undisputed_transactions;
}
