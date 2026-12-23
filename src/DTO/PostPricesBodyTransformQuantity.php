<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Round;

final class PostPricesBodyTransformQuantity extends DTO
{
    #[Required]
    public int $divide_by;

    #[Required]
    public Round $round;
}
