<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetBillingCreditBalanceSummaryQueryFilterApplicabilityScopePrices;
use \StripeSDK\Enums\PriceType;

final class GetBillingCreditBalanceSummaryQueryFilterApplicabilityScope extends DTO
{
    public PriceType $price_type;

    public GetBillingCreditBalanceSummaryQueryFilterApplicabilityScopePrices $prices;
}
