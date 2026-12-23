<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TaxLocation;
use \TypedArray\TypedCollection;

final class GetTaxLocationsResponse200Data extends TypedCollection
{
    protected TaxLocation $type;
}
