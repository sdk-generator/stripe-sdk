<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TaxCode;
use \TypedArray\TypedCollection;

final class GetTaxCodesResponse200Data extends TypedCollection
{
    protected TaxCode $type;
}
