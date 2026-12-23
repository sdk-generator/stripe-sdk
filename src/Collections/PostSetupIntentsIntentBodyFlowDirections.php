<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FlowDirections;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentBodyFlowDirections extends TypedMap
{
    protected FlowDirections $type;
}
