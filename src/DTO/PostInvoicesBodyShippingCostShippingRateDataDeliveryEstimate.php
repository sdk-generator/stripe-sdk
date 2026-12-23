<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesBodyShippingCostShippingRateDataDeliveryEstimate extends DTO
{
    public PostInvoicesBodyShippingCostShippingRateDataDeliveryEstimateMaximum $maximum;

    public PostInvoicesBodyShippingCostShippingRateDataDeliveryEstimateMinimum $minimum;
}
