<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditGrants\Post\Amount;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Monetary extends DTO
{
    #[Required]
    public string $currency;

    #[Required]
    public int $value;
}
