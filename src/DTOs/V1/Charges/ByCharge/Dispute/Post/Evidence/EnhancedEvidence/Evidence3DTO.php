<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence;

/**
 * visa_compelling_evidence3
 */
final class Evidence3DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\VisaCompellingEvidence3\DisputedTransactionDTO $disputed_transaction;
    public \StripeSDK\Collections\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\VisaCompellingEvidence3\UndisputedTransactionsArray $prior_undisputed_transactions;
}
