<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Quote;
use \TypedArray\TypedCollection;

final class QuoteArray extends TypedCollection
{
    protected Quote $type;
}
