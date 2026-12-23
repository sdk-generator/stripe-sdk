<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\TaxRate;
use \TypedArray\TypedCollection;

final class SubscriptionDefaultTaxRates extends TypedCollection
{
    protected TaxRate $type;
}
