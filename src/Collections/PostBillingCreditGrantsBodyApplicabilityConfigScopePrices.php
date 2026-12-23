<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Billing\CreditGrants\Post\ApplicabilityConfig\Scope\Prices\Item;
use \TypedArray\TypedCollection;

final class PostBillingCreditGrantsBodyApplicabilityConfigScopePrices extends TypedCollection
{
    protected Item $type;
}
