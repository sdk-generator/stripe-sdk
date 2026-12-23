<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\SetupAttemptFlowDirectionsItem;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyFlowDirections extends TypedMap
{
    protected SetupAttemptFlowDirectionsItem $type;
}
