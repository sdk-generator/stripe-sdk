<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Replacements;
use \TypedArray\TypedCollection;

final class ForwardingRequestReplacements extends TypedCollection
{
    protected Replacements $type;
}
