<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FromQuote extends DTO
{
    public bool $is_revision;

    #[Required, Length(max: 5000)]
    public string $quote;
}
