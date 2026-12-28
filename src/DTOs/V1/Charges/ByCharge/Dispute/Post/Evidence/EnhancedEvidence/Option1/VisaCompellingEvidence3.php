<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3\PriorUndisputedTransactions;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3\DisputedTransaction;

final class VisaCompellingEvidence3 extends DTO
{
    public DisputedTransaction $disputed_transaction;

    public PriorUndisputedTransactions $prior_undisputed_transactions;
}
