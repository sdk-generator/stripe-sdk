<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\DisputeEnhancedEvidenceVisaCompellingEvidence3PriorUndisputedTransactions;

final class DisputeEnhancedEvidenceVisaCompellingEvidence3 extends DTO
{
    public ?DisputeVisaCompellingEvidence3DisputedTransaction $disputed_transaction;

    #[Required]
    public DisputeEnhancedEvidenceVisaCompellingEvidence3PriorUndisputedTransactions $prior_undisputed_transactions;
}
