<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PromotionCodeCurrencyOption extends DTO
{
    #[Required]
    public int $minimum_amount;
}
