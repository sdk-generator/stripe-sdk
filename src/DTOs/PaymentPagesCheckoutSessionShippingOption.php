<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionShippingOption extends DTO
{
    #[Required]
    public int $shipping_amount;

    #[Required]
    public string|ShippingRate $shipping_rate;
}
