<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\Option1;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\Option1\ShippingRateData\{DeliveryEstimate, FixedAmount};
use \StripeSDK\Enums\{TaxBehavior2, Type104};

final class ShippingRateData extends DTO
{
    public DeliveryEstimate $delivery_estimate;

    #[Required, Length(max: 100)]
    public string $display_name;

    public FixedAmount $fixed_amount;

    public StringMap $metadata;

    public TaxBehavior2 $tax_behavior;

    public string $tax_code;

    public Type104 $type;
}
