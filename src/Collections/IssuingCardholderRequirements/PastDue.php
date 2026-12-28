<?php
declare(strict_types=1);

namespace StripeSDK\Collections\IssuingCardholderRequirements;

use \StripeSDK\Enums\IssuingCardholderRequirementsPastDue;
use \TypedArray\TypedCollection;

final class PastDue extends TypedCollection
{
    protected IssuingCardholderRequirementsPastDue $type;
}
