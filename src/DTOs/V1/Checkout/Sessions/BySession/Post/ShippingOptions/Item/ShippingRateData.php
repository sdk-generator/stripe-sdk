<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData\{
    DeliveryEstimate, FixedAmount
};
use \StripeSDK\Enums\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\{
    ShippingRateDataTaxBehavior, ShippingRateDataType
};

final class ShippingRateData extends DTO
{
    public DeliveryEstimate $delivery_estimate;

    #[Required, Length(max: 100)]
    public string $display_name;

    public FixedAmount $fixed_amount;

    public StringMap $metadata;

    public ShippingRateDataTaxBehavior $tax_behavior;

    public string $tax_code;

    public ShippingRateDataType $type;
}
