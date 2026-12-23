<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Replacements;
use \TypedArray\TypedMap;

final class PostForwardingRequestsBodyReplacements extends TypedMap
{
    protected Replacements $type;
}
