<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Reason12;

final class TaxProductResourceTaxAssociationTransactionAttemptsResourceErrored extends DTO
{
    #[Required]
    public Reason12 $reason;
}
