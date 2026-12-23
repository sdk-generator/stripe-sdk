<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItems\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Tax extends DTO
{
    #[Required]
    public int $total_tax_amount;
}
