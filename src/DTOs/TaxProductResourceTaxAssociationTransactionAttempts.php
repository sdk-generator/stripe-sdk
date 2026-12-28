<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TaxProductResourceTaxAssociationTransactionAttempts extends DTO
{
    public TaxProductResourceTaxAssociationTransactionAttemptsResourceCommitted $committed;

    public TaxProductResourceTaxAssociationTransactionAttemptsResourceErrored $errored;

    #[Required, Length(max: 5000)]
    public string $source;

    #[Required, Length(max: 5000)]
    public string $status;
}
