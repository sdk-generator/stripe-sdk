<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates\Post;

/**
 * delivery_estimate
 *
 * The estimated range for how long shipping will take, meant to be displayable to the customer. This will appear on CheckoutSessions.
 */
final class DeliveryEstimateDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\ShippingRates\Post\DeliveryEstimate\EstimateMaximumDTO $maximum;
    public \StripeSDK\DTOs\V1\ShippingRates\Post\DeliveryEstimate\EstimateMinimumDTO $minimum;
}
