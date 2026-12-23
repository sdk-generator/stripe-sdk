<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Treasury extends DTO
{
    #[Required, Length(max: 5000)]
    public string $received_debit;
}
