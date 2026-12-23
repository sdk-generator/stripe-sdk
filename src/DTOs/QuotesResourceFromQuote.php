<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuotesResourceFromQuote extends DTO
{
    #[Required]
    public bool $is_revision;

    #[Required]
    public string|Quote $quote;
}
