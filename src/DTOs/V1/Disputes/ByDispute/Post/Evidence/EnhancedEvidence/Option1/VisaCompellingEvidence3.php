<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Disputes\ByDispute\Post\Evidence\EnhancedEvidence\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostDisputesDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3PriorUndisputedTransactions;
use \StripeSDK\DTOs\V1\Disputes\ByDispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3\DisputedTransaction;

final class VisaCompellingEvidence3 extends DTO
{
    public DisputedTransaction $disputed_transaction;

    public PostDisputesDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3PriorUndisputedTransactions $prior_undisputed_transactions;
}
