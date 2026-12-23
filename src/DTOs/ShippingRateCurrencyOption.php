<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxBehavior2;

final class ShippingRateCurrencyOption extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public TaxBehavior2 $tax_behavior;
}
