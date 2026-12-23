<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ShippingCost extends DTO
{
    #[Length(max: 5000)]
    public string $shipping_rate;
}
