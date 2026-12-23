<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsSessionBodyShippingOptionsItemShippingRateDataDeliveryEstimate extends DTO
{
    public PostCheckoutSessionsSessionBodyShippingOptionsItemShippingRateDataDeliveryEstimateMaximum $maximum;

    public PostCheckoutSessionsSessionBodyShippingOptionsItemShippingRateDataDeliveryEstimateMinimum $minimum;
}
