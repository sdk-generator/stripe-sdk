<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1;

/**
 * visa_compelling_evidence3
 */
final class Evidence3DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\DisputedTransactionDTO $disputed_transaction;
    public \StripeSDK\Collections\EnhancedEvidenceDTO2Variant1\VisaCompellingEvidence3\UndisputedTransactionsCollection $prior_undisputed_transactions;
}
