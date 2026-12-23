<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\PostFlowDirections;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentBodyFlowDirections extends TypedMap
{
    protected PostFlowDirections $type;
}
