<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditBalanceSummary\Get\Query\Filter;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetBillingCreditBalanceSummaryQueryFilterApplicabilityScopePrices;
use \StripeSDK\Enums\PriceType;

final class ApplicabilityScope extends DTO
{
    public PriceType $price_type;

    public GetBillingCreditBalanceSummaryQueryFilterApplicabilityScopePrices $prices;
}
