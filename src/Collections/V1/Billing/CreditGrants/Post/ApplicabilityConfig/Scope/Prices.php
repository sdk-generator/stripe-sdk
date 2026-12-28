<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Billing\CreditGrants\Post\ApplicabilityConfig\Scope;

use \StripeSDK\DTOs\V1\Billing\CreditGrants\Post\ApplicabilityConfig\Scope\Prices\Item;
use \TypedArray\TypedCollection;

final class Prices extends TypedCollection
{
    protected Item $type;
}
