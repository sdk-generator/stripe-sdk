<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostInvoicesInvoiceBodyShippingCostOption1 extends DTO
{
    #[Length(max: 5000)]
    public string $shipping_rate;

    public PostInvoicesInvoiceBodyShippingCostOption1ShippingRateData $shipping_rate_data;
}
