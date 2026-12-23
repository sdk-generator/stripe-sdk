<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IssuingPhysicalBundle;
use \TypedArray\TypedCollection;

final class GetIssuingPhysicalBundlesResponse200Data extends TypedCollection
{
    protected IssuingPhysicalBundle $type;
}
