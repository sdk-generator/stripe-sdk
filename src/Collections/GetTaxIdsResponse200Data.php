<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TaxId;
use \TypedArray\TypedCollection;

final class GetTaxIdsResponse200Data extends TypedCollection
{
    protected TaxId $type;
}
