<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Transactions\CreateReversal\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingCost extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $amount_tax;
}
