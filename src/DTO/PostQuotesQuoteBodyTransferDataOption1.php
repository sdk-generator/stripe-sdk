<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostQuotesQuoteBodyTransferDataOption1 extends DTO
{
    public int $amount;

    public float $amount_percent;

    #[Required]
    public string $destination;
}
