<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Entitlements;

use \StripeSDK\DTOs\Entitlements\Feature;
use \TypedArray\TypedCollection;

final class FeatureArray extends TypedCollection
{
    protected Feature $type;
}
