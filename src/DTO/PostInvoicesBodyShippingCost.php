<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostInvoicesBodyShippingCost extends DTO
{
    #[Length(max: 5000)]
    public string $shipping_rate;

    public PostInvoicesBodyShippingCostShippingRateData $shipping_rate_data;
}
