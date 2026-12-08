<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\ShippingOptionsDTOVariant1Item\ShippingRateData;

/**
 * delivery_estimate
 */
final class DeliveryEstimateDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\ShippingOptionsDTOVariant1Item\ShippingRateData\DeliveryEstimate\EstimateMaximumDTO $maximum;
    public \StripeSDK\DTOs\ShippingOptionsDTOVariant1Item\ShippingRateData\DeliveryEstimate\EstimateMinimumDTO $minimum;
}
