<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\ShippingRateData;

/**
 * delivery_estimate
 */
final class DeliveryEstimateDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\ShippingRateData\DeliveryEstimate\EstimateMaximumDTO $maximum;
    public \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingCost\ShippingRateData\DeliveryEstimate\EstimateMinimumDTO $minimum;
}
