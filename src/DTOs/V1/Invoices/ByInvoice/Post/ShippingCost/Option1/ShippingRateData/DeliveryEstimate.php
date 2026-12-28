<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\Option1\ShippingRateData;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\Option1\ShippingRateData\DeliveryEstimate\{
    Maximum, Minimum
};

final class DeliveryEstimate extends DTO
{
    public Maximum $maximum;

    public Minimum $minimum;
}
