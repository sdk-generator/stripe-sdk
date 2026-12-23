<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PlanTier;
use \TypedArray\TypedCollection;

final class PlanTiers extends TypedCollection
{
    protected PlanTier $type;
}
