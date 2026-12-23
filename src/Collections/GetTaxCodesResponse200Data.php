<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\TaxCode;
use \TypedArray\TypedCollection;

final class GetTaxCodesResponse200Data extends TypedCollection
{
    protected TaxCode $type;
}
