<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Issuing\PhysicalBundle;
use \TypedArray\TypedCollection;

final class GetIssuingPhysicalBundlesResponse200Data extends TypedCollection
{
    protected PhysicalBundle $type;
}
