<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\ForwardingRequestReplacementsItem;
use \TypedArray\TypedMap;

final class PostForwardingRequestsBodyReplacements extends TypedMap
{
    protected ForwardingRequestReplacementsItem $type;
}
