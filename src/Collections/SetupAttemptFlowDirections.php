<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FlowDirections;
use \TypedArray\TypedCollection;

final class SetupAttemptFlowDirections extends TypedCollection
{
    protected FlowDirections $type;
}
