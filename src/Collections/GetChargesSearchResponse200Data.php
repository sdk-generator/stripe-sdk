<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Charge;
use \TypedArray\TypedCollection;

final class GetChargesSearchResponse200Data extends TypedCollection
{
    protected Charge $type;
}
