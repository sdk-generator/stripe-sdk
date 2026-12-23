<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\SetupAttemptFlowDirectionsItem;
use \TypedArray\TypedCollection;

final class SetupAttemptFlowDirections extends TypedCollection
{
    protected SetupAttemptFlowDirectionsItem $type;
}
