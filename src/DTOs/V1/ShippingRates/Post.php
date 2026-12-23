<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\ShippingRates\Post\{DeliveryEstimate, FixedAmount};
use \StripeSDK\Enums\{TaxBehavior2, Type104};

final class Post extends DTO
{
    public DeliveryEstimate $delivery_estimate;

    #[Required, Length(max: 100)]
    public string $display_name;

    public StringMap $expand;

    public FixedAmount $fixed_amount;

    public StringMap $metadata;

    public TaxBehavior2 $tax_behavior;

    public string $tax_code;

    public Type104 $type;
}
