<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ClimateSupplier;
use \TypedArray\TypedCollection;

final class ClimateProductSuppliers extends TypedCollection
{
    protected ClimateSupplier $type;
}
