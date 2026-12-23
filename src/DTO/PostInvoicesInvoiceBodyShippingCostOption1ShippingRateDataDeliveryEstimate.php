<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesInvoiceBodyShippingCostOption1ShippingRateDataDeliveryEstimate extends DTO
{
    public PostInvoicesInvoiceBodyShippingCostOption1ShippingRateDataDeliveryEstimateMaximum $maximum;

    public PostInvoicesInvoiceBodyShippingCostOption1ShippingRateDataDeliveryEstimateMinimum $minimum;
}
