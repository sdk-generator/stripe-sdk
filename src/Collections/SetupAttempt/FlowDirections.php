<?php
declare(strict_types=1);

namespace StripeSDK\Collections\SetupAttempt;

use \StripeSDK\Enums\SetupAttemptFlowDirections;
use \TypedArray\TypedCollection;

final class FlowDirections extends TypedCollection
{
    protected SetupAttemptFlowDirections $type;
}
