<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\PostFlowDirections;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyFlowDirections extends TypedMap
{
    protected PostFlowDirections $type;
}
