<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsSessionBodyShippingOptionsItem extends DTO
{
    #[Length(max: 5000)]
    public string $shipping_rate;

    public PostCheckoutSessionsSessionBodyShippingOptionsItemShippingRateData $shipping_rate_data;
}
