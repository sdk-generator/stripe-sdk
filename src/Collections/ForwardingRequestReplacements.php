<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Forwarding\RequestReplacements;
use \TypedArray\TypedCollection;

final class ForwardingRequestReplacements extends TypedCollection
{
    protected RequestReplacements $type;
}
