<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Forwarding\Request;

use \StripeSDK\Enums\Forwarding\RequestReplacements;
use \TypedArray\TypedCollection;

final class Replacements extends TypedCollection
{
    protected RequestReplacements $type;
}
