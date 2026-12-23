<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\SetupAttemptFlowDirections as SetupAttemptFlowDirections2;
use \TypedArray\TypedCollection;

final class SetupAttemptFlowDirections extends TypedCollection
{
    protected SetupAttemptFlowDirections2 $type;
}
