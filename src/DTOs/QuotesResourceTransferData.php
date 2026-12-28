<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuotesResourceTransferData extends DTO
{
    public ?int $amount;

    public ?float $amount_percent;

    #[Required]
    public string|Account $destination;
}
