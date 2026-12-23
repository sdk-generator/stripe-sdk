<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\ForwardingRequestReplacementsItem;
use \TypedArray\TypedCollection;

final class ForwardingRequestReplacements extends TypedCollection
{
    protected ForwardingRequestReplacementsItem $type;
}
