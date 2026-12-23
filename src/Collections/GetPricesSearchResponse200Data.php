<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Price;
use \TypedArray\TypedCollection;

final class GetPricesSearchResponse200Data extends TypedCollection
{
    protected Price $type;
}
