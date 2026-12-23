<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditBalanceSummary\Get\Query\Filter;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetBillingCreditBalanceSummaryQueryFilterApplicabilityScopePrices;
use \StripeSDK\Enums\V1\Billing\CreditBalanceSummary\Get\Query\Filter\ApplicabilityScopePriceType;

final class ApplicabilityScope extends DTO
{
    public ApplicabilityScopePriceType $price_type;

    public GetBillingCreditBalanceSummaryQueryFilterApplicabilityScopePrices $prices;
}
