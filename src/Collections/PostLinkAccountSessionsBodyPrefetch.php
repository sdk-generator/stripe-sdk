<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\LinkAccountSessions\PostPrefetch;
use \TypedArray\TypedMap;

final class PostLinkAccountSessionsBodyPrefetch extends TypedMap
{
    protected PostPrefetch $type;
}
