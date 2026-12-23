<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\LinkAccountSessions\PostPermissions;
use \TypedArray\TypedMap;

final class PostLinkAccountSessionsBodyPermissions extends TypedMap
{
    protected PostPermissions $type;
}
