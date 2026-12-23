<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Billing\CreditBalanceSummary\Get\Query\Filter\ApplicabilityScope\Prices\Item;
use \TypedArray\TypedCollection;

final class GetBillingCreditBalanceSummaryQueryFilterApplicabilityScopePrices extends TypedCollection
{
    protected Item $type;
}
