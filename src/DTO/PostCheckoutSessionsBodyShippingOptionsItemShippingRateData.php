<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{TaxBehavior2, Type104};

final class PostCheckoutSessionsBodyShippingOptionsItemShippingRateData extends DTO
{
    public PostCheckoutSessionsBodyShippingOptionsItemShippingRateDataDeliveryEstimate $delivery_estimate;

    #[Required, Length(max: 100)]
    public string $display_name;

    public PostCheckoutSessionsBodyShippingOptionsItemShippingRateDataFixedAmount $fixed_amount;

    public StringMap $metadata;

    public TaxBehavior2 $tax_behavior;

    public string $tax_code;

    public Type104 $type;
}
