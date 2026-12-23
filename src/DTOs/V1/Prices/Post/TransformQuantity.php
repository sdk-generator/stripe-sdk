<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Round;

final class TransformQuantity extends DTO
{
    #[Required]
    public int $divide_by;

    #[Required]
    public Round $round;
}
