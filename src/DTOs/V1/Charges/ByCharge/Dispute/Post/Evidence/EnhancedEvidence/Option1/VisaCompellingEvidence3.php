<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostChargesChargeDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3PriorUndisputedTransactions;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3\DisputedTransaction;

final class VisaCompellingEvidence3 extends DTO
{
    public DisputedTransaction $disputed_transaction;

    public PostChargesChargeDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3PriorUndisputedTransactions $prior_undisputed_transactions;
}
