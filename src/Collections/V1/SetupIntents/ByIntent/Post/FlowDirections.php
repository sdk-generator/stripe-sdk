<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SetupIntents\ByIntent\Post;

use \StripeSDK\Enums\SetupAttemptFlowDirections;
use \TypedArray\TypedMap;

final class FlowDirections extends TypedMap
{
    protected SetupAttemptFlowDirections $type;
}
