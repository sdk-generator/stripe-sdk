<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Capability;
use \TypedArray\TypedCollection;

final class CapabilityArray extends TypedCollection
{
    protected Capability $type;
}
