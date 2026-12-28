<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Issuing;

use \StripeSDK\DTOs\Issuing\PhysicalBundle;
use \TypedArray\TypedCollection;

final class PhysicalBundleArray extends TypedCollection
{
    protected PhysicalBundle $type;
}
