<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\SetupIntentFlowDirections as SetupIntentFlowDirections2;
use \TypedArray\TypedCollection;

final class SetupIntentFlowDirections extends TypedCollection
{
    protected SetupIntentFlowDirections2 $type;
}
