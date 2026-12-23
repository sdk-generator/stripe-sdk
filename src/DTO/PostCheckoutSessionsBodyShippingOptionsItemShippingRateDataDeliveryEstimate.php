<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsBodyShippingOptionsItemShippingRateDataDeliveryEstimate extends DTO
{
    public PostCheckoutSessionsBodyShippingOptionsItemShippingRateDataDeliveryEstimateMaximum $maximum;

    public PostCheckoutSessionsBodyShippingOptionsItemShippingRateDataDeliveryEstimateMinimum $minimum;
}
