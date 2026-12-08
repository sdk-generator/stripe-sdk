<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\ShippingCostDTOVariant1\ShippingRateData;

/**
 * delivery_estimate
 */
final class DeliveryEstimateDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\ShippingCostDTOVariant1\ShippingRateData\DeliveryEstimate\EstimateMaximumDTO $maximum;
    public \StripeSDK\DTOs\ShippingCostDTOVariant1\ShippingRateData\DeliveryEstimate\EstimateMinimumDTO $minimum;
}
