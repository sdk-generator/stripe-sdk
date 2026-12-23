<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostShippingRatesBodyDeliveryEstimate extends DTO
{
    public PostShippingRatesBodyDeliveryEstimateMaximum $maximum;

    public PostShippingRatesBodyDeliveryEstimateMinimum $minimum;
}
