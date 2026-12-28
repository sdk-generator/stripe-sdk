<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Billing\CreditBalanceSummary\Get\Query\Filter\ApplicabilityScope;

use \StripeSDK\DTOs\V1\Billing\CreditBalanceSummary\Get\Query\Filter\ApplicabilityScope\Prices\Item;
use \TypedArray\TypedCollection;

final class Prices extends TypedCollection
{
    protected Item $type;
}
