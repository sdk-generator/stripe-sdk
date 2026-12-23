<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsSessionBodyLineItemsItemPriceDataProductDataTaxDetails extends DTO
{
    #[Length(max: 5000)]
    public string $performance_location;

    public string $tax_code;
}
