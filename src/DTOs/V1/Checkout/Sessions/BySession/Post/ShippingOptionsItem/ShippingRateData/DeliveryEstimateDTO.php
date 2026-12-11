<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptionsItem\ShippingRateData;

/**
 * delivery_estimate
 */
final class DeliveryEstimateDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptionsItem\ShippingRateData\DeliveryEstimate\EstimateMaximumDTO $maximum;
    public \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\ShippingOptionsItem\ShippingRateData\DeliveryEstimate\EstimateMinimumDTO $minimum;
}
