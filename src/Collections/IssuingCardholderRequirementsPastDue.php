<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\IssuingCardholderRequirementsPastDueItem;
use \TypedArray\TypedCollection;

final class IssuingCardholderRequirementsPastDue extends TypedCollection
{
    protected IssuingCardholderRequirementsPastDueItem $type;
}
