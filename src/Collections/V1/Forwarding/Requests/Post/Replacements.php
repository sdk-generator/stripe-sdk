<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Forwarding\Requests\Post;

use \StripeSDK\Enums\Forwarding\RequestReplacements;
use \TypedArray\TypedMap;

final class Replacements extends TypedMap
{
    protected RequestReplacements $type;
}
