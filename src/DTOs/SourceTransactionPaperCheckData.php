<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SourceTransactionPaperCheckData extends DTO
{
    #[Length(max: 5000)]
    public string $available_at;

    #[Length(max: 5000)]
    public string $invoices;
}
