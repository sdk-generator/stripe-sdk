<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Quote;

use \StripeSDK\DTOs\TaxRate;
use \TypedArray\TypedCollection;

final class DefaultTaxRates extends TypedCollection
{
    protected string|TaxRate $type;
}
